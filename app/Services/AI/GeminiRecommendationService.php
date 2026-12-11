<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class GeminiRecommendationService
{
    public function analyzeEngineerMatch(array $project, array $engineer): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new Exception('Gemini API key is missing.');
        }

        $prompt = [
            'task' => 'Analyze how suitable this engineer is for this home design project.',
            'project' => $project,
            'engineer' => $engineer,
            'instructions' => [
                'Evaluate semantic compatibility, not only exact word matches.',
                'Consider specialization, portfolio experience, and project requirements.',
                'Return a compatibility score between 0 and 100.',
                'Provide 2 to 4 short reasons.',
                'Do not invent qualifications or experience.',
                'Return valid JSON only.',
            ],
            'required_format' => [
                'compatibility_score' => 75,
                'reasons' => [
                    'Reason 1',
                    'Reason 2'
                ]
            ]
        ];

        $response = Http::retry(
            3,
            2000
        )
            ->timeout(90)
            ->withHeaders([
                'x-goog-api-key' => $apiKey
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => json_encode($prompt, JSON_UNESCAPED_UNICODE)]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json',
                        'maxOutputTokens' => 500
                    ]
                ]
            );

        if ($response->failed()) {
            throw new Exception('Gemini recommendation API error: ' . $response->body());
        }

        $answer = $response->json('candidates.0.content.parts.0.text');

        if (empty($answer)) {
            throw new Exception('Gemini returned an empty recommendation.');
        }

        $result = json_decode($answer, true);

        if (
            !is_array($result) ||
            !isset($result['compatibility_score'], $result['reasons']) ||
            !is_numeric($result['compatibility_score']) ||
            !is_array($result['reasons'])
        ) {
            throw new Exception('Gemini returned an invalid recommendation format.');
        }

        return [
            'compatibility_score' => max(
                0,
                min(100, (float) $result['compatibility_score'])
            ),
            'reasons' => array_slice(
                array_filter($result['reasons'], 'is_string'),
                0,
                4
            ),
        ];
    }

    public function analyzeCompanyMatch(array $project, array $company): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new Exception('Gemini API key is missing.');
        }

        $prompt = [
            'task' => 'Analyze how suitable this company is for the home design project.',
            'project' => $project,
            'company' => $company,
            'instructions' => [
                'Evaluate semantic compatibility, not only exact word matches.',
                'Consider the company name, description, products, and project requirements.',
                'Do not consider the company location when evaluating compatibility.',
                'Consider the rating only when it is available and greater than zero.',
                'Do not penalize companies that have no rating.',
                'Do not assume the currency of product prices.',
                'Do not invent company services, products, or qualifications.',
                'Return a compatibility score between 0 and 100.',
                'Provide 2 to 4 short reasons.',
                'Return valid JSON only.',
            ],
            'required_format' => [
                'compatibility_score' => 75,
                'reasons' => [
                    'Reason 1',
                    'Reason 2'
                ]
            ]
        ];

        $response = Http::retry(
            3,
            2000
        )
            ->timeout(90)
            ->withHeaders([
                'x-goog-api-key' => $apiKey
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => json_encode($prompt, JSON_UNESCAPED_UNICODE)]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json',
                        'maxOutputTokens' => 500
                    ]
                ]
            );

        if ($response->failed()) {
            throw new Exception('Gemini company recommendation API error: ' . $response->body());
        }

        $answer = $response->json('candidates.0.content.parts.0.text');

        if (empty($answer)) {
            throw new Exception('Gemini returned an empty company recommendation.');
        }

        $result = json_decode($answer, true);

        if (
            !is_array($result) ||
            !isset($result['compatibility_score'], $result['reasons']) ||
            !is_numeric($result['compatibility_score']) ||
            !is_array($result['reasons'])
        ) {
            throw new Exception('Gemini returned an invalid company recommendation format.');
        }

        return [
            'compatibility_score' => max(
                0,
                min(100, (float) $result['compatibility_score'])
            ),
            'reasons' => array_slice(
                array_filter($result['reasons'], 'is_string'),
                0,
                4
            ),
        ];
    }

    public function analyzeCompaniesBatch(array $project, array $companies): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new Exception('Gemini API key is missing.');
        }

        $prompt = [
            'task' => 'Evaluate and rank the following companies for the home design project.',
            'project' => $project,
            'companies' => $companies,
            'instructions' => [
                'Evaluate all companies in one analysis.',
                'Rank companies from highest to lowest compatibility.',
                'Evaluate semantic compatibility, not only exact word matches.',
                'Consider company name, description, products, and project requirements.',
                'Do not consider company location.',
                'Consider rating only when available and greater than zero.',
                'Do not penalize companies without ratings.',
                'Do not assume the currency of product prices.',
                'Do not invent services, products, or qualifications.',
                'Return the best 5 companies only.',
                'Preserve the exact company_id for every result.',
                'Return a compatibility score between 0 and 100.',
                'Provide 2 to 4 short reasons for each company.',
                'Return valid JSON only.',
            ],
            'required_format' => [
                'recommendations' => [
                    [
                        'company_id' => 1,
                        'compatibility_score' => 90,
                        'reasons' => [
                            'Reason 1',
                            'Reason 2'
                        ]
                    ]
                ]
            ]
        ];

        $response = Http::retry(
            3,
            2000
        )
            ->timeout(90)
            ->withHeaders([
                'x-goog-api-key' => $apiKey
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => json_encode($prompt, JSON_UNESCAPED_UNICODE)]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json',
                        'maxOutputTokens' => 1500
                    ]
                ]
            );

        if ($response->failed()) {
            throw new Exception('Gemini batch recommendation API error: ' . $response->body());
        }

        $answer = $response->json('candidates.0.content.parts.0.text');

        if (empty($answer)) {
            throw new Exception('Gemini returned an empty batch recommendation.');
        }

        $result = json_decode($answer, true);

        if (
            !is_array($result) ||
            !isset($result['recommendations']) ||
            !is_array($result['recommendations'])
        ) {
            throw new Exception('Gemini returned an invalid batch recommendation format.');
        }

        $recommendations = [];

        foreach ($result['recommendations'] as $item) {
            if (
                !is_array($item) ||
                !isset($item['company_id'], $item['compatibility_score'], $item['reasons']) ||
                !is_numeric($item['company_id']) ||
                !is_numeric($item['compatibility_score']) ||
                !is_array($item['reasons'])
            ) {
                continue;
            }

            $recommendations[] = [
                'company_id' => (int) $item['company_id'],
                'compatibility_score' => max(
                    0,
                    min(100, (float) $item['compatibility_score'])
                ),
                'reasons' => array_slice(
                    array_filter($item['reasons'], 'is_string'),
                    0,
                    4
                ),
            ];
        }

        if (empty($recommendations)) {
            throw new Exception('Gemini returned no valid company recommendations.');
        }

        return array_slice($recommendations, 0, 5);
    }

    public function analyzeProductsBatch(array $project, array $products): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new Exception('Gemini API key is missing.');
        }

        $prompt = [
            'task' => 'Evaluate and rank products for the home design project.',
            'project' => $project,
            'products' => $products,
            'instructions' => [
                'Evaluate all products in one analysis.',
                'Rank products from highest to lowest compatibility.',
                'Consider semantic compatibility, not only exact word matches.',
                'Consider product name, description, company name, and project requirements.',
                'Consider the project goal, service type, recommended materials, house style, condition, and floor type.',
                'Do not assume product categories when they are not provided.',
                'Do not use product price to exclude or penalize products.',
                'Do not assume the currency of product prices.',
                'Do not invent product features, materials, dimensions, or specifications.',
                'Return the best 5 products only.',
                'Preserve the exact product_id and company_id for every result.',
                'Return a compatibility score between 0 and 100.',
                'Provide 2 to 4 short reasons for each product.',
                'Return valid JSON only.',
            ],
            'required_format' => [
                'recommendations' => [
                    [
                        'product_id' => 1,
                        'company_id' => 1,
                        'compatibility_score' => 90,
                        'reasons' => [
                            'Reason 1',
                            'Reason 2'
                        ]
                    ]
                ]
            ]
        ];

        $response = Http::retry(
            3,
            2000
        )
            ->timeout(90)
            ->withHeaders([
                'x-goog-api-key' => $apiKey
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => json_encode($prompt, JSON_UNESCAPED_UNICODE)]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json',
                        'maxOutputTokens' => 1500
                    ]
                ]
            );

        if ($response->failed()) {
            throw new Exception('Gemini product recommendation API error: ' . $response->body());
        }

        $answer = $response->json('candidates.0.content.parts.0.text');

        if (empty($answer)) {
            throw new Exception('Gemini returned an empty product recommendation.');
        }

        $result = json_decode($answer, true);

        Log::error('Gemini raw product response', [
            'answer' => $answer,
            'decoded' => $result,
        ]);

        if (
            !is_array($result) ||
            !isset($result['recommendations']) ||
            !is_array($result['recommendations'])
        ) {
            throw new Exception('Gemini returned an invalid product recommendation format.');
        }

        $recommendations = [];

        foreach ($result['recommendations'] as $item) {
            if (
                !is_array($item) ||
                !isset($item['product_id'], $item['company_id'], $item['compatibility_score'], $item['reasons']) ||
                !is_numeric($item['product_id']) ||
                !is_numeric($item['company_id']) ||
                !is_numeric($item['compatibility_score']) ||
                !is_array($item['reasons'])
            ) {
                continue;
            }

            $recommendations[] = [
                'product_id' => (int) $item['product_id'],
                'company_id' => (int) $item['company_id'],
                'compatibility_score' => max(
                    0,
                    min(100, (float) $item['compatibility_score'])
                ),
                'reasons' => array_slice(
                    array_filter($item['reasons'], 'is_string'),
                    0,
                    4
                ),
            ];
        }

        if (empty($recommendations)) {
            throw new Exception('Gemini returned no valid product recommendations.');
        }

        return array_slice($recommendations, 0, 5);
    }
}
