<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Company;
use App\Services\AI\GeminiRecommendationService;

class CompanyRecommendationController extends Controller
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

        // Project data for Gemini (location is intentionally excluded)
        $projectData = [
            'project_goal' => $project->project_goal,
            'service_type' => $project->service_type,
            'budget' => $project->budget,
            'recommended_materials' => $project->recommended_materials,
            'preferred_style' => $project->house->preferred_style ?? null,
            'area' => $project->house->area ?? null,
            'number_of_rooms' => $project->house->number_of_rooms ?? null,
        ];

        // Initial company filtering
        $projectText = mb_strtolower(
            ($project->service_type ?? '') . ' ' .
            ($project->project_goal ?? '') . ' ' .
            ($project->recommended_materials ?? '')
        );

        $projectText = $this->getSynonyms($projectText);
        $projectTokens = $this->getTokens($projectText);

        $companies = Company::with([
            'user',
            'products' => function ($query) {
                $query->select(
                    'product_id',
                    'company_id',
                    'name',
                    'description'
                )->limit(10);
            }
        ])
        ->whereHas('user', function ($query) {
            $query->where('role', 'company');
        })
        ->get();

        // Calculate preliminary matching scores
        $companies = $companies->map(function ($company) use ($projectTokens) {

            $productText = $company->products->map(function ($product) {
                return ($product->name ?? '') . ' ' .
                       ($product->description ?? '');
            })->implode(' ');

            $companyText = mb_strtolower(
                ($company->company_name ?? '') . ' ' .
                ($company->description ?? '') . ' ' .
                $productText
            );

            $companyText = $this->getSynonyms($companyText);
            $companyTokens = $this->getTokens($companyText);

            $descriptionMatch = $this->matchPercentage(
                $companyTokens,
                $projectTokens
            );

            return [
                'company' => $company,
                'preliminary_score' => $descriptionMatch,
            ];
        })
        ->sortByDesc('preliminary_score')
        ->take(15)
        ->values();

        // Prepare the 15 filtered companies for batch AI analysis
        $batchCompanies = $companies->map(function ($item) {
            $company = $item['company'];

            return [
                'company_id' => $company->company_id,
                'company_name' => $company->company_name,
                'description' => $company->description,
                'rating' => $company->rating,
                'products' => $company->products->map(function ($product) {
                    return [
                        'name' => $product->name,
                        'description' => $product->description,
                    ];
                })->toArray(),
            ];
        })->toArray();

        $recommendations = [];

        try {
            // Analyze all candidate companies in one Gemini request
            $aiRecommendations = $this->geminiRecommendationService
                ->analyzeCompaniesBatch($projectData, $batchCompanies);

            // Match Gemini results with the original company records
            $companiesById = $companies->keyBy(function ($item) {
                return $item['company']->company_id;
            });

            foreach ($aiRecommendations as $aiItem) {
                $companyId = $aiItem['company_id'];

                // Ignore any company not included in the filtered candidates
                if (!$companiesById->has($companyId)) {
                    continue;
                }

                $company = $companiesById[$companyId]['company'];

                $recommendations[] = [
                    'company_id' => $company->company_id,
                    'company_name' => $company->company_name,
                    'compatibility_percentage' => $aiItem['compatibility_score'],
                    'reasons' => $aiItem['reasons'],
                ];
            }

            // Use fallback if Gemini returned no valid candidate results
            if (empty($recommendations)) {
                throw new \Exception(
                    'No valid company recommendations were returned.'
                );
            }

        } catch (\Throwable $e) {

            // Fallback to traditional matching scores
            foreach ($companies as $item) {
                $company = $item['company'];

                $recommendations[] = [
                    'company_id' => $company->company_id,
                    'company_name' => $company->company_name,
                    'compatibility_percentage' => round(
                        $item['preliminary_score'],
                        2
                    ),
                    'reasons' => [
                        'AI analysis was unavailable; the traditional matching score was used.'
                    ],
                ];
            }

            usort($recommendations, function ($a, $b) {
                return $b['compatibility_percentage']
                    <=> $a['compatibility_percentage'];
            });

            $recommendations = array_slice($recommendations, 0, 5);
        }

        // Ensure the final results are sorted and limited to 5
        usort($recommendations, function ($a, $b) {
            return $b['compatibility_percentage']
                <=> $a['compatibility_percentage'];
        });

        $recommendations = array_slice($recommendations, 0, 5);

        return response()->json([
            'project_id' => $project->project_id,
            'total_companies' => count($recommendations),
            'recommendations' => $recommendations,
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
