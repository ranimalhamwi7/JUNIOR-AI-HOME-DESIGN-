<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CostEstimationController extends Controller
{
    // Get all cost estimations belonging to the client
    public function index(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $projects = $client->projects()
            ->with('costEstimation')
            ->get();

        $estimations = $projects
            ->pluck('costEstimation')
            ->filter()
            ->values();

        return response()->json([
            'message' => 'Cost estimations retrieved successfully',
            'estimations' => $estimations
        ], 200);
    }

    // Get cost estimation for a specific project
    public function show(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()
            ->with('costEstimation')
            ->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        if (!$project->costEstimation) {
            return response()->json([
                'message' => 'Cost estimation not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Cost estimation retrieved successfully',
            'estimation' => $project->costEstimation
        ], 200);
    }

    // Create cost estimation for a project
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

        if ($project->costEstimation()->exists()) {
            return response()->json([
                'message' => 'Cost estimation already exists for this project'
            ], 409);
        }

        $validator = Validator::make($request->all(), [
            'painting_cost' => 'nullable|numeric|min:0',
            'renovation_cost' => 'nullable|numeric|min:0',
            'furnishing_cost' => 'nullable|numeric|min:0',
            'design_cost' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        $data['total_cost'] =
            ($data['painting_cost'] ?? 0) +
            ($data['renovation_cost'] ?? 0) +
            ($data['furnishing_cost'] ?? 0) +
            ($data['design_cost'] ?? 0);

        $estimation = $project->costEstimation()->create($data);

        return response()->json([
            'message' => 'Cost estimation created successfully',
            'estimation' => $estimation
        ], 201);
    }

    // Update existing cost estimation
    public function update(Request $request, $projectId)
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

        $estimation = $project->costEstimation;

        if (!$estimation) {
            return response()->json([
                'message' => 'Cost estimation not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'painting_cost' => 'sometimes|nullable|numeric|min:0',
            'renovation_cost' => 'sometimes|nullable|numeric|min:0',
            'furnishing_cost' => 'sometimes|nullable|numeric|min:0',
            'design_cost' => 'sometimes|nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $estimation->fill($validator->validated());

        $estimation->total_cost =
            ($estimation->painting_cost ?? 0) +
            ($estimation->renovation_cost ?? 0) +
            ($estimation->furnishing_cost ?? 0) +
            ($estimation->design_cost ?? 0);

        $estimation->save();

        return response()->json([
            'message' => 'Cost estimation updated successfully',
            'estimation' => $estimation
        ], 200);
    }

    // Delete cost estimation
    public function destroy(Request $request, $projectId)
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

        $estimation = $project->costEstimation;

        if (!$estimation) {
            return response()->json([
                'message' => 'Cost estimation not found'
            ], 404);
        }

        $estimation->delete();

        return response()->json([
            'message' => 'Cost estimation deleted successfully'
        ], 200);
    }
}