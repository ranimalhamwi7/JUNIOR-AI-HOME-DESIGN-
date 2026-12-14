<?php

namespace App\Services\Vision;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Exception;

class VisionGeminiService
{
    public function analyzeRoom(array $images, string $userRequest): string
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new Exception('Gemini API key is missing.');
        }

        if (empty($images) || count($images) > 3) {
            throw new Exception('You must provide between 1 and 3 images.');
        }

        if (empty(trim($userRequest))) {
            throw new Exception('The user request cannot be empty.');
        }

        $parts = [];

        $parts[] = [
            'text' => "You are an expert interior design vision assistant.

Analyze the provided room images and the user's requested changes.

Your task is to generate a detailed English image-editing prompt for an AI image editing model.

IMPORTANT RULES:
1. Preserve the original room geometry, proportions, and camera angle.
2. Preserve doors, windows, walls, ceiling, and flooring unless explicitly requested to change them.
3. Preserve all existing furniture and decorative objects unless the user explicitly requests changing them.
4. Only modify the elements requested by the user.
5. If the user requests changing an object that does not exist in the image, do not invent it. Explain the mismatch and suggest an appropriate alternative.
6. Do not invent room features or objects.
7. Keep the result realistic and consistent with the original lighting and perspective.
8. Return only the final detailed English editing prompt. Do not include explanations or analysis.

USER REQUEST:
{$userRequest}"
        ];

        foreach ($images as $image) {
            if (!$image instanceof UploadedFile || !$image->isValid()) {
                throw new Exception('One or more uploaded images are invalid.');
            }

            $mimeType = $image->getMimeType();

            if (!in_array($mimeType, [
                'image/jpeg',
                'image/png',
                'image/webp'
            ], true)) {
                throw new Exception('Only JPG, PNG, and WEBP images are supported.');
            }

            $parts[] = [
                'inline_data' => [
                    'mime_type' => $mimeType,
                    'data' => base64_encode(
                        file_get_contents($image->getRealPath())
                    )
                ]
            ];
        }

        $response = Http::timeout(90)
            ->withHeaders([
                'x-goog-api-key' => $apiKey
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => $parts
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 1500
                    ]
                ]
            );

        if ($response->failed()) {
            throw new Exception(
                'Gemini Vision API error: ' . $response->body()
            );
        }

        $answer = $response->json('candidates.0.content.parts.0.text');

        if (empty($answer)) {
            throw new Exception('Gemini returned an empty vision prompt.');
        }

        return trim($answer);
    }
}
