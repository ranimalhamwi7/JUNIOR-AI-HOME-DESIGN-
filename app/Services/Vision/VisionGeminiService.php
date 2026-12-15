<?php

namespace App\Services\Vision;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Exception;

class VisionGeminiService
{
    public function analyzeRoom(array $images, string $userRequest): array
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
            'text' => "You are an expert AI interior design vision assistant.

أنت مساعد ذكاء اصطناعي خبير في تحليل وتصميم الديكور الداخلي.

Analyze all provided room images and understand the user's requested changes.
حلّل جميع صور الغرفة وافهم التعديلات التي يطلبها المستخدم.

Your task is to generate two separate outputs:

مهمتك إنشاء مخرجين منفصلين:

1. DISPLAY_DESCRIPTION:
A clear and detailed description of the proposed changes in the same language used by the user (Arabic or English).

وصف واضح ومفصل للتعديلات المقترحة بنفس اللغة التي استخدمها المستخدم، سواء العربية أو الإنجليزية.

2. EDITING_PROMPT:
A detailed and precise English prompt for an AI image-editing model.

تعليمات إنجليزية دقيقة ومفصلة تُستخدم لتنفيذ تعديل الصورة بواسطة نموذج الذكاء الاصطناعي.

IMPORTANT RULES:
القواعد المهمة:

1. Preserve the original room geometry, proportions, and camera angle.
حافظ على هندسة الغرفة وأبعادها النسبية وزاوية التصوير الأصلية.

2. Preserve doors, windows, walls, ceiling, and flooring unless explicitly requested to change them.
حافظ على الأبواب والنوافذ والجدران والسقف والأرضيات إلا إذا طلب المستخدم تغييرها صراحةً.

3. Preserve all existing furniture and decorative objects unless explicitly requested to change them.
حافظ على جميع قطع الأثاث والديكورات الموجودة إلا إذا طلب المستخدم تغييرها صراحةً.

4. Only modify the elements requested by the user.
عدّل العناصر التي طلب المستخدم تغييرها فقط.

5. Never invent existing room features or objects.
لا تخترع عناصر أو تفاصيل غير موجودة في الغرفة.

6. If the requested object does not exist in the image, explain this in DISPLAY_DESCRIPTION and suggest an appropriate alternative. Do not pretend the object exists.
إذا كان العنصر المطلوب تغييره غير موجود بالصورة، وضّح ذلك في وصف العرض واقترح بديلاً مناسباً.

7. Keep the result realistic and consistent with the original lighting and perspective.
حافظ على واقعية النتيجة وتناسقها مع الإضاءة والمنظور الأصليين.

8. EDITING_PROMPT must always be written in English.
يجب أن تكون تعليمات تعديل الصورة دائماً باللغة الإنجليزية.

9. LANGUAGE DETECTION IS MANDATORY:
First, identify the language of USER REQUEST.
If USER REQUEST is written in English, DISPLAY_DESCRIPTION MUST be written entirely in English.
If USER REQUEST is written in Arabic, DISPLAY_DESCRIPTION MUST be written entirely in Arabic.
Never use Arabic for DISPLAY_DESCRIPTION when the user writes in English.
Never use English for DISPLAY_DESCRIPTION when the user writes in Arabic.
Do not determine the language from the system instructions or image content. Determine it only from USER REQUEST.

10. Return valid JSON only, using exactly these two keys:
أعد JSON صالحاً فقط، باستخدام هذين المفتاحين حصراً:

{
    \"display_description\": \"...\",
    \"editing_prompt\": \"...\"
}

Do not include Markdown or additional explanations.
لا تضف تنسيق Markdown أو شروحات إضافية.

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
                        'maxOutputTokens' => 1500,
                        'responseMimeType' => 'application/json'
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
            throw new Exception('Gemini returned an empty vision response.');
        }

        $result = json_decode(trim($answer), true);

        if (
            !is_array($result) ||
            empty($result['display_description']) ||
            empty($result['editing_prompt'])
        ) {
            throw new Exception('Gemini returned an invalid vision response.');
        }

        return [
            'display_description' => trim($result['display_description']),
            'editing_prompt' => trim($result['editing_prompt']),
        ];
    }
}
