<?php

namespace App\Services\Vision\ProjectVision;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ProjectVisionGeminiService
{
    public function analyzeProject(array $projectData, array $images = []): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new Exception('Gemini API key is missing.');
        }

        $parts = [];

        $parts[] = [
            'text' => "You are an expert architectural and interior design consultant.

Analyze the complete house and project information, together with all provided property images.

LANGUAGE REQUIREMENT:
- Detect the primary language used in the project information and user-provided room details.
- Write vision_title, vision_description, room_description, and all recommended_materials in that same language.
- If the project information is Arabic, return these fields in Arabic.
- If the project information is English, return these fields in English.
- Follow the same rule for any other detected language.
- All image_prompt values must always be written in detailed English.

PROJECT INFORMATION:
" . json_encode(
                $projectData,
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
            ) . "

IMPORTANT REQUIREMENTS:

1. Analyze the project, house, budget, preferred style, property condition, finishing status, and all rooms.
2. Analyze all provided property images as general visual references for the house. Do not assign uploaded images to specific rooms.
3. Create a separate and unique interior design for every room listed in the project data.
4. Every room design must respect its room type, dimensions, area, and details.
5. Every room must have its own detailed description explaining the proposed colors, furniture, materials, lighting, decoration, and visual changes.
6. Every room must have its own separate recommended_materials array containing materials specifically selected for that room.
7. Do not return the same generic material list for every room. Select materials according to the room's function, design, furniture, surfaces, and proposed finishes.
8. Every room must also have its own detailed English image prompt for generating its redesigned interior.
9. Designs must include meaningful visual changes such as adding or changing furniture, colors, materials, lighting, and decoration.
10. Do not merely reproduce or rearrange the uploaded photographs.
11. Do not invent measurements or property features that are not provided.
12. Respect the available budget as much as possible.
13. Return valid JSON only, without Markdown or additional explanations.

Return exactly this JSON structure:

{
    \"vision_title\": \"Title in the detected project language\",
    \"vision_description\": \"General design vision in the detected project language\",
    \"recommended_materials\": [
        \"General material 1 in the detected project language\",
        \"General material 2 in the detected project language\"
    ],
    \"overall_image_prompt\": \"Detailed English prompt for generating a complete cohesive house interior design\",
    \"room_image_prompts\": [
        {
            \"room_id\": 1,
            \"room_description\": \"Detailed room design description in the detected project language\",
            \"recommended_materials\": [
                \"Room-specific material 1 in the detected project language\",
                \"Room-specific material 2 in the detected project language\"
            ],
            \"image_prompt\": \"Detailed English prompt for generating this specific room design\"
        }
    ]
}

Include exactly one room_image_prompts entry for every room in the provided project data.

Use the actual room_id supplied for each room.

Each room must have its own room_description, its own recommended_materials array, and its own image_prompt.

The overall_image_prompt must describe a complete cohesive house interior design in detailed English."
        ];

        foreach ($images as $image) {
            if (
                empty($image['mime_type']) ||
                empty($image['data']) ||
                !in_array($image['mime_type'], [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ], true)
            ) {
                throw new Exception('One or more property images are invalid.');
            }

            $parts[] = [
                'inline_data' => [
                    'mime_type' => $image['mime_type'],
                    'data' => $image['data'],
                ],
            ];
        }

       $response = Http::timeout(240)->retry(
    3,
    5000,
    function ($exception, $request) {
        return $exception instanceof \Illuminate\Http\Client\ConnectionException
            || (
                $exception instanceof \Illuminate\Http\Client\RequestException
                && in_array($exception->response->status(), [429, 500, 502, 503, 504], true)
            );
    },
    throw: false
)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => $parts,
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'maxOutputTokens' => 5000,
                        'responseMimeType' => 'application/json',
                    ],
                ]
            );

       if ($response->failed()) {
    Log::info('Project Vision Gemini response', [
        'status' => $response->status(),
    ]);

    if (in_array($response->status(), [429, 500, 502, 503, 504], true)) {
        throw new Exception(
            'Gemini temporary service error: ' . $response->body()
        );
    }

    throw new Exception(
        'Gemini Project Vision API error: ' . $response->body()
    );
}
        Log::info('Project Vision Gemini raw response', [
        'response' => $response->json(),
        ]);

        $answer = $response->json('candidates.0.content.parts.0.text');

        if (empty($answer)) {
            throw new Exception('Gemini returned an empty project vision response.');
        }

        $result = json_decode(trim($answer), true);

        if (
            !is_array($result) ||
            empty($result['vision_title']) ||
            empty($result['vision_description']) ||
            empty($result['overall_image_prompt']) ||
            !isset($result['recommended_materials']) ||
            !is_array($result['recommended_materials']) ||
            !isset($result['room_image_prompts']) ||
            !is_array($result['room_image_prompts'])
        ) {
            throw new Exception('Gemini returned an invalid project vision response.');
        }

        foreach ($result['room_image_prompts'] as $roomPrompt) {
            if (
                !isset($roomPrompt['room_id']) ||
                empty($roomPrompt['room_description']) ||
                !isset($roomPrompt['recommended_materials']) ||
                !is_array($roomPrompt['recommended_materials']) ||
                empty($roomPrompt['recommended_materials']) ||
                empty($roomPrompt['image_prompt'])
            ) {
                throw new Exception('Gemini returned incomplete room design data.');
            }
        }

        return [
            'vision_title' => trim($result['vision_title']),
            'vision_description' => trim($result['vision_description']),
            'recommended_materials' => $result['recommended_materials'],
            'overall_image_prompt' => trim($result['overall_image_prompt']),
            'room_image_prompts' => $result['room_image_prompts'],
        ];
    }
}
