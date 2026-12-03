<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProposalController extends Controller
{
    // Get all proposals belonging to the client's projects
    public function index(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $projects = $client->projects()->with('proposal')->get();

        $proposals = $projects
            ->pluck('proposal')
            ->filter()
            ->values();

        return response()->json([
            'message' => 'Proposals retrieved successfully',
            'proposals' => $proposals
        ], 200);
    }

    // Get proposal for a specific project
    public function show(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = $client->projects()
            ->with('proposal')
            ->find($projectId);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        if (!$project->proposal) {
            return response()->json([
                'message' => 'Proposal not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Proposal retrieved successfully',
            'proposal' => $project->proposal
        ], 200);
    }

    // Create a proposal for a project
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

        if ($project->proposal()->exists()) {
            return response()->json([
                'message' => 'A proposal already exists for this project'
            ], 409);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'publish_date' => 'nullable|date',
            'status' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $proposal = $project->proposal()->create(
            $validator->validated()
        );

        return response()->json([
            'message' => 'Proposal published successfully',
            'proposal' => $proposal
        ], 201);
    }

    // Update an existing proposal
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

        $proposal = $project->proposal;

        if (!$proposal) {
            return response()->json([
                'message' => 'Proposal not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'publish_date' => 'sometimes|nullable|date',
            'status' => 'sometimes|nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $proposal->update($validator->validated());

        return response()->json([
            'message' => 'Proposal updated successfully',
            'proposal' => $proposal
        ], 200);
    }

    // Delete an existing proposal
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

        $proposal = $project->proposal;

        if (!$proposal) {
            return response()->json([
                'message' => 'Proposal not found'
            ], 404);
        }

        $proposal->delete();

        return response()->json([
            'message' => 'Proposal deleted successfully'
        ], 200);
    }
}