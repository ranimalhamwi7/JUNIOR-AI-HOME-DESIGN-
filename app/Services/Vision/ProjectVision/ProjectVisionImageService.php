<?php

namespace App\Services\Vision\ProjectVision;

use Illuminate\Support\Facades\Http;
use Exception;

class ProjectVisionImageService
{
    public function generateImage(
        string $prompt,
        array $referenceImages = []
    ): array {
        $accountId = config('services.cloudflare.account_id');
        $apiToken = config('services.cloudflare.api_token');
        $model = config('services.cloudflare.model');

        if (empty($accountId) || empty($apiToken)) {
            throw new Exception('Cloudflare credentials are missing.');
        }

        if (empty(trim($prompt))) {
            throw new Exception('The image generation prompt cannot be empty.');
        }

        if (count($referenceImages) > 4) {
            throw new Exception(
                'Cloudflare supports a maximum of 4 reference images.'
            );
        }

        $multipartData = [
            [
                'name' => 'prompt',
                'contents' => $prompt,
            ],
        ];

        foreach ($referenceImages as $index => $image) {
            if (
                empty($image['mime_type']) ||
                empty($image['data']) ||
                !in_array($image['mime_type'], [
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                ], true)
            ) {
                throw new Exception('One or more reference images are invalid.');
            }

            $imageData = base64_decode($image['data'], true);

            if ($imageData === false) {
                throw new Exception('A reference image contains invalid data.');
            }

            $processedImage = $this->prepareReferenceImage($imageData);

            $multipartData[] = [
                'name' => 'input_image_' . $index,
                'contents' => $processedImage,
                'filename' => 'reference_' . $index . '.jpg',
                'headers' => [
                    'Content-Type' => 'image/jpeg',
                ],
            ];
        }

        $response = Http::asMultipart()
            ->timeout(180)
            ->withToken($apiToken)
            ->post(
                "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$model}",
                $multipartData
            );

        if ($response->failed() || !$response->json('success')) {
            throw new Exception(
                'Cloudflare Image Generation API error: ' . $response->body()
            );
        }

        $base64Image = $response->json('result.image');

        if (empty($base64Image)) {
            throw new Exception('Cloudflare returned an empty generated image.');
        }

        $imageData = base64_decode($base64Image, true);

        if ($imageData === false) {
            throw new Exception('Cloudflare returned invalid image data.');
        }

        return [
            'image' => $imageData,
            'mime_type' => 'image/jpeg',
        ];
    }

    private function prepareReferenceImage(string $imageData): string
    {
        $imageInfo = getimagesizefromstring($imageData);

        if ($imageInfo === false) {
            throw new Exception('A reference image could not be processed.');
        }

        [$width, $height] = $imageInfo;

        if ($width < 512 && $height < 512) {
            return $imageData;
        }

        if (!extension_loaded('gd')) {
            throw new Exception(
                'PHP GD extension is required to resize reference images.'
            );
        }

        $sourceImage = imagecreatefromstring($imageData);

        if ($sourceImage === false) {
            throw new Exception('Failed to load a reference image.');
        }

        $scale = min(511 / $width, 511 / $height);

        $newWidth = max(1, (int) floor($width * $scale));
        $newHeight = max(1, (int) floor($height * $scale));

        $resizedImage = imagecreatetruecolor(
            $newWidth,
            $newHeight
        );

        if ($resizedImage === false) {
            imagedestroy($sourceImage);

            throw new Exception('Failed to create a resized reference image.');
        }

        $whiteBackground = imagecolorallocate(
            $resizedImage,
            255,
            255,
            255
        );

        imagefill($resizedImage, 0, 0, $whiteBackground);

        imagecopyresampled(
            $resizedImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            $width,
            $height
        );

        ob_start();

        imagejpeg($resizedImage, null, 90);

        $resizedData = ob_get_clean();

        imagedestroy($sourceImage);
        imagedestroy($resizedImage);

        if ($resizedData === false || empty($resizedData)) {
            throw new Exception('Failed to encode a resized reference image.');
        }

        return $resizedData;
    }
}
