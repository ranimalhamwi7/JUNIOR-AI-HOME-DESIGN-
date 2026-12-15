<?php

namespace App\Http\Controllers;

use App\Services\Vision\RoomVisionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class RoomVisionController extends Controller
{
    protected RoomVisionService $visionService;

    public function __construct(RoomVisionService $visionService)
    {
        $this->visionService = $visionService;
    }

    public function edit(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'user_request' => 'required|string|min:3|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $images = $request->file('images');

            $result = $this->visionService->editRoom(
                $images,
                $request->user_request
            );

            $results = [];

            foreach ($result['results'] as $index => $editedImage) {
                $results[] = [
                    'before' => 'data:' . $images[$index]->getMimeType()
                        . ';base64,' . base64_encode(
                            file_get_contents($images[$index]->getRealPath())
                        ),
                    'after' => 'data:' . $editedImage['mime_type']
                        . ';base64,' . base64_encode($editedImage['image']),
                ];
            }

            return response()->json([
                'message' => 'Room image edited successfully',
                'project_id' => $project->project_id,
                'display_description' => $result['display_description'],
                'results' => $results,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Room image editing failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
