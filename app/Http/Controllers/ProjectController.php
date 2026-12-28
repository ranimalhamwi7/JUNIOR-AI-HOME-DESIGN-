<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Engineer;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    // Display all projects belonging to the logged-in client
    public function index(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $projects = $client->projects()->with('house')->get();

        return response()->json([
            'message' => 'Projects retrieved successfully',
            'projects' => $projects
        ], 200);
    }

    // Display details of a specific project
    public function show(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()
            ->with('house')
            ->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Project retrieved successfully',
            'project' => $project
        ], 200);
    }
    // update project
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

        $validator = Validator::make($request->all(), [
            'budget' => 'sometimes|nullable|numeric|min:0',
            'project_goal' => 'sometimes|required|string',
            'service_type' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $project->update($validator->validated());

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project->fresh()
        ], 200);
    }
    // Delete project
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

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully'
        ], 200);
    }
    // Create a new project
    public function store(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'house_id' => 'required|integer',
            'budget' => 'nullable|numeric|min:0',
            'project_goal' => 'required|string',
            'service_type' => 'required|string|max:255',
            'status' => 'nullable|string|max:255',
            'recommended_materials' => 'nullable|string',
            'recommended_companies' => 'nullable|string',
            'recommended_engineers' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $house = $client->houses()
            ->find($request->house_id);

        if (!$house) {
            return response()->json([
                'message' => 'House not found or does not belong to you'
            ], 404);
        }

        $data = $validator->validated();

        unset($data['house_id']);

        $project = $house->projects()->create(array_merge(
            $data,
            ['client_id' => $client->client_id]
        ));

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project
        ], 201);
    }
    // Display all engineers for the client
    public function availableEngineers()
    {
        $engineers = Engineer::with('user')->get();

        return response()->json([
            'message' => 'Engineers retrieved successfully',
            'engineers' => $engineers
        ], 200);
    }


    // Display a single engineer profile for the client
    public function showEngineer($engineerId)
    {
        $engineer = Engineer::with([
            'user' => function ($query) {
                $query->select('user_id', 'name', 'profile_photo_path');
            }
        ])->find($engineerId);

        if (!$engineer) {
            return response()->json([
                'message' => 'Engineer not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Engineer retrieved successfully',
            'engineer' => $engineer
        ], 200);
    }


    // Assign one engineer to a project
    public function assignEngineer(Request $request, $projectId)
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

        // Check engineer ID
        $validator = Validator::make($request->all(), [
            'engineer_id' => 'required|integer|exists:engineers,engineer_id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if project already has an engineer
        if ($project->engineers()->exists()) {
            return response()->json([
                'message' => 'An engineer is already assigned to this project'
            ], 409);
        }

        // Assign engineer
        $project->engineers()->attach($request->engineer_id);

        return response()->json([
            'message' => 'Engineer assigned successfully',
            'project_id' => $project->project_id,
            'engineer_id' => $request->engineer_id
        ], 200);
    }
}
