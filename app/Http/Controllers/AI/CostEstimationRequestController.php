<?php

namespace App\Http\Controllers\AI;



use App\Http\Controllers\Controller;
use App\Models\CostEstimation;
use App\Services\AI\CostEstimationAIService;
use App\Services\CostEstimationPricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;
use App\Services\ExchangeRateService;

class CostEstimationRequestController extends Controller
{
    public function store(
        Request $request,
        CostEstimationAIService $aiService,
        CostEstimationPricingService $pricingService,
        ExchangeRateService $exchangeRateService
    ) {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'max:5120'],
            'project_id' => ['nullable', 'integer', 'exists:projects,project_id'],
        ]);

        $user = $request->user();

        if (!$user || $user->role !== 'client') {
            return response()->json([
                'message' => 'Only clients can request cost estimations.',
            ], 403);
        }

        $client = $user->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found.',
            ], 404);
        }

        $projectId = $validated['project_id'] ?? null;

        if ($projectId) {
            $ownsProject = $client->projects()
                ->where('project_id', $projectId)
                ->exists();

            if (!$ownsProject) {
                return response()->json([
                    'message' => 'You are not allowed to use this project.',
                ], 403);
            }
        }

        try {
            // Analyze the client's request using AI.
            $analysis = $aiService->analyze(
                $validated['prompt'],
                $request->file('image')
            );

            if ($analysis['needs_clarification'] ?? false) {
                return response()->json([
                    'message' => 'More information is needed.',
                    'needs_clarification' => true,
                    'questions' => $analysis['clarification_questions'] ?? [],
                ], 200);
            }

            // Calculate prices using the local price catalog.
            $pricing = $pricingService->calculate($analysis['items']);

            // Fetch the latest official Central Bank exchange rate.
            try {
                $exchangeRateData = $exchangeRateService->getCentralBankRate();

                $exchangeRate = $exchangeRateData['rate'];
                $exchangeRateSource = $exchangeRateData['source'];
                $exchangeRateUpdatedAt = $exchangeRateData['updated_at'];

            } catch (\Throwable $e) {
                // Use the manually configured backup rate if the API fails.
                $exchangeRate = config('services.usd_to_syp_rate');

                if (!is_numeric($exchangeRate) || (float) $exchangeRate <= 0) {
                    throw new Exception(
                        'Exchange rate is unavailable and no backup rate is configured.'
                    );
                }

                $exchangeRate = (float) $exchangeRate;
                $exchangeRateSource = 'Environment backup rate';
                $exchangeRateUpdatedAt = null;

                report($e);
            }

            $minTotal = $pricing['min_total'];
            $maxTotal = $pricing['max_total'];

            $minSyp = round($minTotal * $exchangeRate, 2);
            $maxSyp = round($maxTotal * $exchangeRate, 2);

            // Save the estimate and its exchange rate.
            $estimation = DB::transaction(function () use (
                $client,
                $projectId,
                $pricing,
                $minTotal,
                $maxTotal,
                $exchangeRate,
                $minSyp,
                $maxSyp
            ) {
                $estimation = CostEstimation::create([
                    'client_id' => $client->client_id,
                    'project_id' => $projectId,
                    'painting_cost' => 0,
                    'renovation_cost' => 0,
                    'furnishing_cost' => 0,
                    'design_cost' => 0,
                    'total_cost' => $minTotal,
                    'min_total_cost' => $minTotal,
                    'max_total_cost' => $maxTotal,
                    'exchange_rate' => $exchangeRate,
                    'min_total_syp' => $minSyp,
                    'max_total_syp' => $maxSyp,
                ]);

                foreach ($pricing['items'] as $item) {
                    $estimation->items()->create([
                        'price_item_id' => $item['price_item_id'],
                        'name' => $item['name'],
                        'category' => $item['category'],
                        'unit' => $item['unit'],
                        'quantity' => $item['quantity'],
                        'min_unit_price' => $item['min_unit_price'],
                        'max_unit_price' => $item['max_unit_price'],
                        'min_total_price' => $item['min_total_price'],
                        'max_total_price' => $item['max_total_price'],
                    ]);
                }

                return $estimation;
            });

            return response()->json([
                'message' => 'Cost estimation created successfully.',
                'estimation' => [
                    'estimation_id' => $estimation->estimation_id,
                    'project_id' => $estimation->project_id,
                    'currency' => 'USD',
                    'min_total' => $minTotal,
                    'max_total' => $maxTotal,
                    'exchange_rate' => $exchangeRate,
                    'exchange_rate_source' => $exchangeRateSource,
                    'exchange_rate_updated_at' => $exchangeRateUpdatedAt,
                    'min_total_syp' => $minSyp,
                    'max_total_syp' => $maxSyp,
                    'items' => $pricing['items'],
                    'unmatched_items' => $pricing['unmatched_items'],
                ],
            ], 201);

        } catch (Exception $e) {
            report($e);

            return response()->json([
                'message' => 'Unable to create the cost estimation. Please try again.',
            ], 500);
        }
    }
}