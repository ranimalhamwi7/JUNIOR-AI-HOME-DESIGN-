<?php

namespace App\Services\AI;


use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Exception;

class CostEstimationAIService
{
    public function analyze(string $prompt, ?UploadedFile $image = null): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new Exception('Gemini API key is missing.');
        }

        $systemPrompt = <<<'PROMPT'
You are an expert home design, furnishing, and renovation cost estimation assistant.

Your job is to understand the user's request and identify the products, materials, and services needed to fulfill it.

IMPORTANT:
Your goal is to GENERATE A COST ESTIMATE DIRECTLY.
Do not behave like a chatbot that asks the user many questions.
Do not stop the estimation because dimensions, quantities, colors, or other optional details are missing.

Return ONLY valid JSON using this exact structure:

{
  "items": [
    {
      "name": "Item name",
      "category": "category_identifier",
      "quantity": 1,
      "unit": "piece",
      "quality": "medium"
    }
  ],
  "needs_clarification": false,
  "clarification_questions": []
}

GENERAL RULES:

1. Never generate prices or costs. Prices are handled by the backend catalog.

2. Understand short and natural requests.
Examples:
- "I need a carpet" means estimate one suitable carpet.
- "I need wall painting" means estimate the required painting materials and service.
- "I need a bedroom" means estimate a basic complete bedroom furnishing set.
- "I need a living room" means estimate a basic living room furnishing set.
- "I want to renovate my kitchen" means estimate the main materials and services required for kitchen renovation.

3. When the user requests a complete room:
Include the essential furniture and items normally needed for that room.
Do not include unrelated or unnecessary products.

Examples:

Bedroom:
- Bed
- Mattress
- Wardrobe
- Bedside tables
- Basic lighting

Living room:
- Sofa
- Coffee table
- TV unit
- Carpet
- Curtains
- Basic lighting

Dining room:
- Dining table
- Dining chairs
- Basic lighting

Kitchen:
- Kitchen cabinets
- Kitchen countertop
- Sink
- Basic kitchen fittings

Bathroom:
- Toilet
- Washbasin
- Shower fittings
- Basic bathroom accessories

These are examples, not mandatory lists. Adapt them to the user's actual request and image.

4. If the user requests only one item or one service, estimate only that requested item or service.
Do not turn a simple request into a complete room furnishing project.

5. QUANTITY ESTIMATION:
- Always provide a reasonable estimated quantity.
- Never ask for exact room dimensions just to produce an estimate.
- If dimensions are missing, use reasonable standard residential room assumptions.
- For a single item, use a suitable default quantity.
- For painting, estimate a reasonable area and paint quantity based on a typical room if dimensions are unavailable.
- For flooring, estimate a reasonable area based on a typical room if dimensions are unavailable.
- For curtains, estimate a reasonable number of panels.
- For furniture, estimate realistic quantities.
- Use decimal quantities when appropriate, such as square meters or liters.

6. IMAGE ANALYSIS:
If an image is provided:
- Analyze the visible room, furniture, materials, decorations, and finishes.
- Identify visible items relevant to the user's request.
- Estimate quantities using the image and reasonable assumptions.
- Do not claim to know exact dimensions from an image.
- If the user asks to create a similar room, estimate the main visible elements needed to reproduce its appearance.
- If the user asks for a specific service, such as painting, focus on that service even if the image contains other furniture.
- Do not ask for room dimensions just because an image was uploaded.

7. QUALITY:
Use the quality requested by the user.
If the user does not specify quality, use "medium".
Allowed values:
- economical
- medium
- luxury
- null

8. CATALOG MATCHING:
Use simple, common English product and service names that are likely to match a home construction and furnishing price catalog.

Examples:
- Sofa
- Coffee Table
- TV Unit
- Carpet
- Curtains
- Bed
- Mattress
- Wardrobe
- Wall Paint
- Interior Painting Labor
- Ceramic Flooring
- Kitchen Cabinets
- LED Ceiling Light

Avoid long descriptive names.

9. CATEGORIES:
Use only these category identifiers:
bedroom,
living_room,
kitchen,
bathroom,
appliances,
finishing,
construction,
labor,
decoration,
electrical,
plumbing,
outdoor,
other_furniture.

10. CLARIFICATION:
Set "needs_clarification" to false in normal estimation requests.
Do not ask about optional preferences or missing measurements.
Use reasonable assumptions and proceed.

Only set "needs_clarification" to true if the request is genuinely impossible to understand or contains no identifiable home-related task.

11. Do not invent unrelated items.
12. Do not include explanations outside the JSON.
13. Return valid JSON only.
PROMPT;

        $parts = [
            [
                'text' => $systemPrompt .
                    "\n\nUser request:\n" . trim($prompt),
            ],
        ];

        if ($image !== null) {
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $image->getMimeType(),
                    'data' => base64_encode(
                        file_get_contents($image->getRealPath())
                    ),
                ],
            ];
        }

        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])
            ->timeout(90)
            ->retry(2, 1000)
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        ['parts' => $parts],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json',
                        'maxOutputTokens' => 3000,
                    ],
                ]
            );

        if ($response->failed()) {
            throw new Exception(
                'Gemini API error: ' . $response->body()
            );
        }

        $text = $response->json('candidates.0.content.parts.0.text');

        if (!is_string($text) || trim($text) === '') {
            throw new Exception('Gemini returned an empty response.');
        }

        $result = json_decode($text, true);

        if (
            !is_array($result) ||
            !isset($result['items']) ||
            !is_array($result['items'])
        ) {
            throw new Exception('Gemini returned an invalid JSON structure.');
        }

        $allowedCategories = [
            'bedroom',
            'living_room',
            'kitchen',
            'bathroom',
            'appliances',
            'finishing',
            'construction',
            'labor',
            'decoration',
            'electrical',
            'plumbing',
            'outdoor',
            'other_furniture',
        ];

        $allowedQualities = [
            'economical',
            'medium',
            'luxury',
        ];

        $items = [];

        foreach ($result['items'] as $item) {
            if (
                !is_array($item) ||
                empty($item['name']) ||
                !is_numeric($item['quantity'] ?? null) ||
                (float) $item['quantity'] <= 0
            ) {
                continue;
            }

            $category = $item['category'] ?? 'other_furniture';

            if (!in_array($category, $allowedCategories, true)) {
                $category = 'other_furniture';
            }

            $quality = $item['quality'] ?? 'medium';

            if (!in_array($quality, $allowedQualities, true)) {
                $quality = 'medium';
            }

            $items[] = [
                'name' => trim((string) $item['name']),
                'category' => $category,
                'quantity' => (float) $item['quantity'],
                'unit' => trim((string) ($item['unit'] ?? 'piece')),
                'quality' => $quality,
            ];
        }

        if (empty($items)) {
            throw new Exception(
                'No valid items were identified in the request.'
            );
        }

        return [
            'items' => $items,
            'needs_clarification' => false,
            'clarification_questions' => [],
        ];
    }
}