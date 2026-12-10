<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Project;
use App\Models\Product;
use App\Services\AI\GeminiRecommendationService;

class ProductRecommendationController extends Controller
{
    protected $geminiRecommendationService;

    public function __construct(
        GeminiRecommendationService $geminiRecommendationService
    ) {
        $this->geminiRecommendationService = $geminiRecommendationService;
    }

    public function index(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = Project::with('house')
            ->where('project_id', $projectId)
            ->where('client_id', $client->client_id)
            ->first();

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        $projectData = [
            'project_goal' => $project->project_goal,
            'service_type' => $project->service_type,
            'budget' => $project->budget,
            'recommended_materials' => $project->recommended_materials,
            'preferred_style' => $project->house->preferred_style ?? null,
            'area' => $project->house->area ?? null,
            'number_of_rooms' => $project->house->number_of_rooms ?? null,
            'house_condition' => $project->house->house_condition ?? null,
            'finishing_status' => $project->house->finishing_status ?? null,
            'floor_type' => $project->house->floor_type ?? null,
        ];

        // Prepare project keywords for preliminary matching
        $projectText = mb_strtolower(
            ($project->project_goal ?? '') . ' ' .
            ($project->service_type ?? '') . ' ' .
            ($project->recommended_materials ?? '') . ' ' .
            ($project->house->preferred_style ?? '') . ' ' .
            ($project->house->house_condition ?? '') . ' ' .
            ($project->house->finishing_status ?? '') . ' ' .
            ($project->house->floor_type ?? '')
        );

        $projectText = $this->getSynonyms($projectText);
        $projectTokens = $this->getTokens($projectText);

        // Load all products with their company information.
        // No user-role filtering: products from all companies are included.
        $products = Product::with('company')->get();

        // Calculate preliminary compatibility scores
        $products = $products->map(function ($product) use ($projectTokens) {

            $company = $product->company;

            $productText = mb_strtolower(
                ($product->name ?? '') . ' ' .
                ($product->description ?? '') . ' ' .
                ($product->category ?? '') . ' ' .
                ($product->search_aliases ?? '') . ' ' .
                ($product->color ?? '') . ' ' .
                ($product->dimensions ?? '') . ' ' .
                ($company->company_name ?? '') . ' ' .
                ($company->description ?? '')
            );

            $productText = $this->getSynonyms($productText);
            $productTokens = $this->getTokens($productText);

            $score = $this->matchPercentage(
                $productTokens,
                $projectTokens
            );

            return [
                'product' => $product,
                'preliminary_score' => $score,
            ];
        })
        
        ->values();

        // Distribute candidates across companies
        $products = $products
            ->groupBy(function ($item) {
                return $item['product']->company_id;
            })
            ->map(function ($companyProducts) {
                return $companyProducts->take(2);
            })
            ->flatten(1)
            ->sortByDesc('preliminary_score')
            ->take(5)
            ->values();

        // Log candidate distribution by company
        Log::info('Product candidates by company', [
            'companies' => $products->groupBy(function ($item) {
                return $item['product']->company->company_name ?? 'Unknown';
            })->map->count()->toArray(),
        ]);

        if ($products->isEmpty()) {
            return response()->json([
                'project_id' => $project->project_id,
                'total_products' => 0,
                'recommendations' => [],
            ]);
        }

        // Prepare the 5 candidate products for Gemini
        $batchProducts = $products->map(function ($item) {
            $product = $item['product'];

            return [
                'product_id' => $product->product_id,
                'name' => $product->name,
                'description' => $product->description,
                'category' => $product->category,
                'company_id' => $product->company_id,
                'company_name' => $product->company->company_name ?? null,
                'company_description' => $product->company->description ?? null,
            ];
        })->toArray();

        $recommendations = [];

        try {
            // Analyze all 5 products in one Gemini request
            $aiRecommendations = $this->geminiRecommendationService
                ->analyzeProductsBatch($projectData, $batchProducts);

            $productsById = $products->keyBy(function ($item) {
                return $item['product']->product_id;
            });

            foreach ($aiRecommendations as $aiItem) {
                $productId = $aiItem['product_id'];

                // Accept only products from the original candidate list
                if (!$productsById->has($productId)) {
                    continue;
                }

                $product = $productsById[$productId]['product'];

                // Verify that the returned company ID matches the product
                if ((int) $product->company_id !== (int) $aiItem['company_id']) {
                    continue;
                }

                $recommendations[] = [
                    'product_id' => $product->product_id,
                    'product_name' => $product->name,
                    'company_id' => $product->company_id,
                    'company_name' => $product->company->company_name ?? null,
                    'image_url' => $product->image_url,
                    'compatibility_percentage' => $aiItem['compatibility_score'],
                    'reasons' => $aiItem['reasons'],
                ];
            }

            if (empty($recommendations)) {
                throw new \Exception(
                    'No valid product recommendations were returned.'
                );
            }

        } catch (\Throwable $e) {

            // Log the actual Gemini error
            Log::error('Product Gemini recommendation failed', [
                'message' => $e->getMessage(),
            ]);

            // Fallback to preliminary matching scores
            foreach ($products as $item) {
                $product = $item['product'];

                $recommendations[] = [
                    'product_id' => $product->product_id,
                    'product_name' => $product->name,
                    'company_id' => $product->company_id,
                    'company_name' => $product->company->company_name ?? null,
                    'image_url' => $product->image_url,
                    'compatibility_percentage' => round(
                        $item['preliminary_score'],
                        2
                    ),
                    'reasons' => [
                        'AI analysis was unavailable; the traditional matching score was used.'
                    ],
                ];
            }
        }

        // Sort by compatibility score
        usort($recommendations, function ($a, $b) {
            return $b['compatibility_percentage']
                <=> $a['compatibility_percentage'];
        });

        // Ensure no company contributes more than two products
        $finalRecommendations = [];
        $companyCounts = [];

        foreach ($recommendations as $recommendation) {
            $companyId = $recommendation['company_id'];

            if ($companyId === null) {
                continue;
            }

            $companyCounts[$companyId] = $companyCounts[$companyId] ?? 0;

            if ($companyCounts[$companyId] >= 2) {
                continue;
            }

            $finalRecommendations[] = $recommendation;
            $companyCounts[$companyId]++;

            if (count($finalRecommendations) === 5) {
                break;
            }
        }

        return response()->json([
            'project_id' => $project->project_id,
            'total_products' => count($finalRecommendations),
            'recommendations' => $finalRecommendations,
        ]);
    }

    private function getSynonyms($text)
    {
        $synonyms = [
            'interior design' => [
                'تصميم داخلي',
                'ديكور',
                'ديكور داخلي',
                'إكساء',
                'تشطيب',
                'furnishing',
                'decoration',
            ],

            'wood' => [
                'خشب',
                'نجارة',
                'أعمال خشبية',
                'أثاث',
                'furniture',
                'woodwork',
            ],

            'marble' => [
                'رخام',
                'غرانيت',
                'حجر',
                'granite',
                'stone',
            ],

            'glass' => [
                'زجاج',
                'واجهات زجاجية',
                'زجاج مقسى',
                'tempered glass',
            ],

            'lighting' => [
                'إنارة',
                'إضاءة',
                'ثريات',
                'مصابيح',
                'ديكور إنارة',
            ],

            'flooring' => [
                'أرضيات',
                'سيراميك',
                'بورسلان',
                'باركيه',
                'موكيت',
                'سجاد',
                'tiles',
                'carpets',
            ],

            'kitchen' => [
                'مطابخ',
                'مطابخ حديثة',
                'ألمنيوم',
                'خزائن مطبخ',
                'kitchens',
            ],

            'curtains' => [
                'ستائر',
                'أقمشة',
                'مفروشات',
                'textiles',
                'curtains',
            ],

            'finishing' => [
                'إكساء',
                'تشطيب',
                'دهانات',
                'طلاءات',
                'مواد بناء',
                'finishing',
                'paints',
            ],

            'furniture' => [
                'أثاث',
                'كنب',
                'طاولات',
                'أسرة',
                'خزائن',
                'كراسي',
                'sofa',
                'table',
                'bed',
                'wardrobe',
                'chair',
            ],

            'decor' => [
                'ديكور',
                'مرايا',
                'إكسسوارات',
                'زينة',
                'mirrors',
                'accessories',
                'decoration',
            ],

            'doors' => [
                'أبواب',
                'أبواب خشبية',
                'أبواب داخلية',
                'door',
                'doors',
            ],

            'windows' => [
                'نوافذ',
                'شبابيك',
                'ألمنيوم',
                'window',
                'windows',
            ],

            'bathroom' => [
                'حمام',
                'أدوات صحية',
                'مغاسل',
                'حنفيات',
                'sanitary',
                'washbasin',
                'faucet',
            ],
        ];

        $text = mb_strtolower($text);

        foreach ($synonyms as $keyword => $words) {
            if (str_contains($text, mb_strtolower($keyword))) {
                $text .= ' ' . implode(' ', $words);
            }

            foreach ($words as $word) {
                if (str_contains($text, mb_strtolower($word))) {
                    $text .= ' ' . $keyword;
                    break;
                }
            }
        }

        return $text;
    }

    private function getTokens($text)
    {
        $stopWords = [
            'and', 'or', 'the', 'a', 'an', 'of', 'in',
            'for', 'with', 'to', 'is', 'are', 'project'
        ];

        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text);

        $tokens = preg_split('/\s+/', trim($text));

        return array_values(array_unique(array_filter(
            $tokens,
            function ($token) use ($stopWords) {
                return $token !== '' && !in_array($token, $stopWords);
            }
        )));
    }

    private function matchPercentage(
        array $sourceTokens,
        array $targetTokens
    ) {
        if (empty($sourceTokens) || empty($targetTokens)) {
            return 0;
        }

        $matches = array_intersect($sourceTokens, $targetTokens);

        return (count($matches) / count($sourceTokens)) * 100;
    }
}
