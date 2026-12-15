<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HouseController extends Controller
{
    private const ALLOWED_PROPERTY_CONDITIONS = [
        'New House',
        'Needs Renovation',
    ];

    private const ALLOWED_FINISHING_STATUSES = [
        'Shell',
        'Semi Finished',
        'Finished',
    ];

    private const ALLOWED_PREFERRED_STYLES = [
        'Modern',
        'Luxury',
        'Minimal',
        'Classic',
        'Contemporary',
    ];

    private function storeRules(): array
    {
        return [
            'area' => 'required|numeric|min:1',
            'number_of_rooms' => 'required|integer|min:1',
            'property_condition' => 'required|in:' . implode(',', self::ALLOWED_PROPERTY_CONDITIONS),
            'house_condition' => 'nullable|string|max:255',
            'finishing_status' => 'required|in:' . implode(',', self::ALLOWED_FINISHING_STATUSES),
            'city' => 'required|string|max:255',
            'preferred_style' => 'required|in:' . implode(',', self::ALLOWED_PREFERRED_STYLES),
            'floor_type' => 'nullable|string|max:255',
            'house_direction' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'images' => 'nullable|string',
        ];
    }

    private function updateRules(): array
    {
        return [
            'area' => 'sometimes|required|numeric|min:1',
            'number_of_rooms' => 'sometimes|required|integer|min:1',
            'property_condition' => 'sometimes|required|in:' . implode(',', self::ALLOWED_PROPERTY_CONDITIONS),
            'house_condition' => 'sometimes|nullable|string|max:255',
            'finishing_status' => 'sometimes|required|in:' . implode(',', self::ALLOWED_FINISHING_STATUSES),
            'city' => 'sometimes|required|string|max:255',
            'preferred_style' => 'sometimes|required|in:' . implode(',', self::ALLOWED_PREFERRED_STYLES),
            'floor_type' => 'nullable|string|max:255',
            'house_direction' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'images' => 'nullable|string',
        ];
    }

    // Display all houses belonging to the logged-in client
    public function index(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $houses = $client->houses()->get();

        return response()->json([
            'message' => 'Houses retrieved successfully',
            'houses' => $houses
        ], 200);
    }

    // Display details of a specific house
    public function show(Request $request, $houseId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $house = $client->houses()->find($houseId);

        if (!$house) {
            return response()->json([
                'message' => 'House not found'
            ], 404);
        }

        return response()->json([
            'message' => 'House retrieved successfully',
            'house' => $house
        ], 200);
    }

    // Create a new house
    public function store(Request $request)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), $this->storeRules());

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $house = $client->houses()->create(
            $validator->validated()
        );

        return response()->json([
            'message' => 'House created successfully',
            'house' => $house
        ], 201);
    }

    // Update a specific house
    public function update(Request $request, $houseId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $house = $client->houses()->find($houseId);

        if (!$house) {
            return response()->json([
                'message' => 'House not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), $this->updateRules());

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $house->update($validator->validated());

        return response()->json([
            'message' => 'House updated successfully',
            'house' => $house->fresh()
        ], 200);
    }

    // Delete a specific house
    public function destroy(Request $request, $houseId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $house = $client->houses()->find($houseId);

        if (!$house) {
            return response()->json([
                'message' => 'House not found'
            ], 404);
        }

        $house->delete();

        return response()->json([
            'message' => 'House deleted successfully'
        ], 200);
    }
}
