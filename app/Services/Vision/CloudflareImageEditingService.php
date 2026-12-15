<?php

namespace App\Services\Vision;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Exception;

class CloudflareImageEditingService
{
    public function editImages(array $images, string $prompt): array
    {
        $accountId = config('services.cloudflare.account_id');
        $apiToken = config('services.cloudflare.api_token');
        $model = config('services.cloudflare.model');

        if (empty($accountId) || empty($apiToken)) {
            throw new Exception('Cloudflare credentials are missing.');
        }

        if (empty($images) || count($images) > 3) {
            throw new Exception('You must provide between 1 and 3 images.');
        }

        if (empty(trim($prompt))) {
            throw new Exception('The editing prompt cannot be empty.');
        }

        $results = [];

        foreach ($images as $index => $image) {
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

            $response = Http::timeout(180)
                ->withToken($apiToken)
                ->attach(
                    "input_image_{$index}",
                    file_get_contents($image->getRealPath()),
                    $image->getClientOriginalName()
                )
                ->post(
                    "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$model}",
                    [
                        'prompt' => $prompt,
                    ]
                );

            if ($response->failed() || !$response->json('success')) {
                throw new Exception(
                    'Cloudflare Image Editing API error: ' . $response->body()
                );
            }

            $base64Image = $response->json('result.image');

            if (empty($base64Image)) {
                throw new Exception('Cloudflare returned an empty image.');
            }

            $imageData = base64_decode($base64Image, true);

            if ($imageData === false) {
                throw new Exception('Cloudflare returned invalid image data.');
            }

            $results[] = [
                'image' => $imageData,
                'mime_type' => 'image/jpeg',
                'original_name' => $image->getClientOriginalName(),
            ];
        }

        return $results;
    }
}
