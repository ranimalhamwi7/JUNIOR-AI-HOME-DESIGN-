<?php

namespace App\Services\Vision;

class RoomVisionService
{
    protected VisionGeminiService $geminiService;

    protected CloudflareImageEditingService $cloudflareService;

    public function __construct(
        VisionGeminiService $geminiService,
        CloudflareImageEditingService $cloudflareService
    ) {
        $this->geminiService = $geminiService;
        $this->cloudflareService = $cloudflareService;
    }

    public function editRoom(array $images, string $userRequest): array
    {
        // Step 1: Analyze room images and generate both descriptions.
        $geminiResult = $this->geminiService->analyzeRoom(
            $images,
            $userRequest
        );

        // Step 2: Use the English editing prompt to edit images.
        $editedImages = $this->cloudflareService->editImages(
            $images,
            $geminiResult['editing_prompt']
        );

        // Step 3: Return the description and edited images.
        return [
            'success' => true,
            'display_description' => $geminiResult['display_description'],
            'editing_prompt' => $geminiResult['editing_prompt'],
            'results' => $editedImages,
        ];
    }
}
