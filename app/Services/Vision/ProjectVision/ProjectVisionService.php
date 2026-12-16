<?php

namespace App\Services\Vision\ProjectVision;

use App\Models\Project;
use App\Models\Vision;
use App\Models\VisionImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;
use Throwable;

class ProjectVisionService
{
    public function __construct(
        private ProjectVisionGeminiService $geminiService,
        private ProjectVisionImageService $imageService
    ) {
    }

    public function generate(Project $project): Vision
    {
        $house = $project->house;

        if (!$house) {
            throw new Exception('The project does not have a house.');
        }

        $house->loadMissing(['rooms', 'propertyImages']);

        if ($house->rooms->isEmpty()) {
            throw new Exception('The house does not have any rooms.');
        }

        $projectData = [
            'project' => [
                'budget' => $project->budget,
                'project_goal' => $project->project_goal,
                'service_type' => $project->service_type,
            ],
            'house' => [
                'area' => $house->area,
                'location' => $house->location,
                'latitude' => $house->latitude,
                'longitude' => $house->longitude,
                'preferred_style' => $house->preferred_style,
                'property_condition' => $house->property_condition,
                'finishing_status' => $house->finishing_status,
            ],
            'rooms' => $house->rooms->map(function ($room) {
                return [
                    'room_id' => $room->room_id,
                    'room_type' => $room->room_type,
                    'length' => $room->length,
                    'width' => $room->width,
                    'area' => $room->area,
                    'details' => $room->details,
                ];
            })->values()->all(),
        ];

        $disk = Storage::disk('public');
        $images = [];

        foreach ($house->propertyImages as $houseImage) {
            $path = $houseImage->image_path;

            if (!$disk->exists($path)) {
                throw new Exception(
                    'A saved property image could not be found: ' . $path
                );
            }

            $mimeType = File::mimeType($disk->path($path));

            if (!in_array($mimeType, [
                'image/jpeg',
                'image/png',
                'image/webp',
            ], true)) {
                throw new Exception(
                    'A property image has an unsupported format.'
                );
            }

            $images[] = [
                'mime_type' => $mimeType,
                'data' => base64_encode($disk->get($path)),
            ];
        }

        $visionData = $this->geminiService->analyzeProject(
            $projectData,
            $images
        );

        if (
            empty($visionData['overall_image_prompt']) ||
            !is_array($visionData['room_image_prompts'] ?? null)
        ) {
            throw new Exception('Gemini returned incomplete image prompts.');
        }

        $referenceImages = array_slice($images, 0, 4);
        $generatedImages = [];

        try {
            // Validate room prompts and their design details.
            $roomPrompts = [];

            $expectedRoomIds = $house->rooms
                ->pluck('room_id')
                ->map(fn ($id) => (string) $id)
                ->all();

            foreach ($visionData['room_image_prompts'] as $roomPrompt) {
                if (
                    !isset($roomPrompt['room_id']) ||
                    empty($roomPrompt['room_description']) ||
                    !isset($roomPrompt['recommended_materials']) ||
                    !is_array($roomPrompt['recommended_materials']) ||
                    empty($roomPrompt['recommended_materials']) ||
                    empty($roomPrompt['image_prompt'])
                ) {
                    throw new Exception(
                        'Gemini returned incomplete room design data.'
                    );
                }

                $roomId = (string) $roomPrompt['room_id'];

                if (isset($roomPrompts[$roomId])) {
                    throw new Exception(
                        'Gemini returned duplicate room designs.'
                    );
                }

                $roomPrompts[$roomId] = [
                    'image_prompt' => trim($roomPrompt['image_prompt']),
                    'room_description' => trim($roomPrompt['room_description']),
                    'recommended_materials' => $roomPrompt['recommended_materials'],
                ];
            }

            // Reject designs for rooms that do not belong to this house.
            if (array_diff(array_keys($roomPrompts), $expectedRoomIds)) {
                throw new Exception(
                    'Gemini returned designs for rooms that do not belong to this house.'
                );
            }

            // Ensure every actual room has exactly one design.
            if (array_diff($expectedRoomIds, array_keys($roomPrompts))) {
                throw new Exception(
                    'Gemini did not return a design for every room.'
                );
            }

            // Generate the overall house image first.
            $overallImage = $this->imageService->generateImage(
                $visionData['overall_image_prompt'],
                $referenceImages
            );

            $generatedImages[] = [
                'room_id' => null,
                'image_type' => 'overall',
                'room_description' => null,
                'recommended_materials' => null,
                'image' => $overallImage['image'],
                'path' => 'visions/' . Str::uuid() . '.jpg',
            ];

            // Generate one image for every actual room.
            foreach ($house->rooms as $room) {
                $roomId = (string) $room->room_id;
                $roomData = $roomPrompts[$roomId];

                $roomImage = $this->imageService->generateImage(
                    $roomData['image_prompt'],
                    $referenceImages
                );

                $generatedImages[] = [
                    'room_id' => $room->room_id,
                    'image_type' => 'room',
                    'room_description' => $roomData['room_description'],
                    'recommended_materials' => $roomData['recommended_materials'],
                    'image' => $roomImage['image'],
                    'path' => 'visions/' . Str::uuid() . '.jpg',
                ];
            }

            // Save all generated image files.
            foreach ($generatedImages as $index => $generatedImage) {
                if (!$disk->put(
                    $generatedImage['path'],
                    $generatedImage['image']
                )) {
                    throw new Exception(
                        'Failed to save a generated vision image.'
                    );
                }

                unset($generatedImages[$index]['image']);
            }

            $overallImagePath = $generatedImages[0]['path'];

            $existingVision = Vision::where(
                'project_id',
                $project->project_id
            )->with('images')->first();

            $oldImagePaths = [];

            if ($existingVision) {
                if ($existingVision->vision_image_path) {
                    $oldImagePaths[] = $existingVision->vision_image_path;
                }

                foreach ($existingVision->images as $oldImage) {
                    $oldImagePaths[] = $oldImage->image_path;
                }
            }

            $vision = DB::transaction(function () use (
                $project,
                $visionData,
                $generatedImages,
                $overallImagePath
            ) {
                $vision = Vision::updateOrCreate(
                    [
                        'project_id' => $project->project_id,
                    ],
                    [
                        'vision_title' => $visionData['vision_title'],
                        'vision_description' => $visionData['vision_description'],
                        'vision_image_path' => $overallImagePath,
                        'recommended_materials' => $visionData['recommended_materials'],
                    ]
                );

                $vision->images()->delete();

                foreach ($generatedImages as $generatedImage) {
                    VisionImage::create([
                        'vision_id' => $vision->vision_id,
                        'room_id' => $generatedImage['room_id'],
                        'image_path' => $generatedImage['path'],
                        'image_type' => $generatedImage['image_type'],
                        'room_description' => $generatedImage['room_description'],
                        'recommended_materials' => $generatedImage['recommended_materials'],
                    ]);
                }

                return $vision;
            });

            // Delete previous files only after successful database update.
            foreach (array_unique($oldImagePaths) as $oldPath) {
                $disk->delete($oldPath);
            }

            return $vision->load('images.room');

        } catch (Throwable $exception) {
            // Remove newly generated files if the operation fails.
            foreach ($generatedImages as $generatedImage) {
                if ($disk->exists($generatedImage['path'])) {
                    $disk->delete($generatedImage['path']);
                }
            }

            throw $exception;
        }
    }
}
