<?php

namespace App\Services\Vision;

use Illuminate\Http\UploadedFile;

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
        // Step 1: Generate a detailed editing prompt using Gemini.
        $editingPrompt = $this->geminiService->analyzeRoom(
            $images,
            $userRequest
        );

        // Step 2: Edit the original images using Cloudflare.
        $editedImages = $this->cloudflareService->editImages(
            $images,
            $editingPrompt
        );

        // Step 3: Return the editing results.
        return [
            'success' => true,
            'editing_prompt' => $editingPrompt,
            'results' => $editedImages,
        ];
    }
}
