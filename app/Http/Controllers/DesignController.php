<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DesignController extends Controller
{
    // Get all designs belonging to the logged-in client
    public function index(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $projects = $client->projects()->with('designs')->get();

        $designs = $projects->flatMap(function ($project) {
            return $project->designs;
        })->values();

        return response()->json([
            'message' => 'Designs retrieved successfully',
            'designs' => $designs
        ], 200);
    }

    // Get all designs for a specific project
    public function show(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()
            ->with('designs')
            ->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Designs retrieved successfully',
            'designs' => $project->designs
        ], 200);
    }

    // Create a design for a specific project
    public function store(Request $request, $projectId)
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
            'design_type' => 'nullable|string|max:255',
            'design_image' => 'nullable|string|max:255',
            'model_3d' => 'nullable|string|max:255',
            'generated_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $design = $project->designs()->create(
            $validator->validated()
        );

        return response()->json([
            'message' => 'Design created successfully',
            'design' => $design
        ], 201);
    }

    // Update a specific design
    public function update(Request $request, $projectId, $designId)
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

        $design = $project->designs()
            ->where('design_id', $designId)
            ->first();

        if (!$design) {
            return response()->json([
                'message' => 'Design not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'design_type' => 'sometimes|nullable|string|max:255',
            'design_image' => 'sometimes|nullable|string|max:255',
            'model_3d' => 'sometimes|nullable|string|max:255',
            'generated_date' => 'sometimes|nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $design->update($validator->validated());

        return response()->json([
            'message' => 'Design updated successfully',
            'design' => $design
        ], 200);
    }

    // Delete a specific design
    public function destroy(Request $request, $projectId, $designId)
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

        $design = $project->designs()
            ->where('design_id', $designId)
            ->first();

        if (!$design) {
            return response()->json([
                'message' => 'Design not found'
            ], 404);
        }

        $design->delete();

        return response()->json([
            'message' => 'Design deleted successfully'
        ], 200);
    }
}