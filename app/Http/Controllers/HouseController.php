<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HouseController extends Controller
{
    // Create a new house for the logged-in client
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'area' => 'required|numeric|min:1',
            'number_of_rooms' => 'required|integer|min:1',

            'finishing_status' => 'required|in:shell,semi_finished,finished',

            'city' => 'required|string|max:255',

            'preferred_style' => 'required|in:modern,classic',

            'house_condition' => 'nullable|string|max:255',

            'floor_type' => 'nullable|string|max:255',

            'house_direction' => 'nullable|string|max:255',

            'location' => 'nullable|string|max:255',

            'address' => 'nullable|string',

            'latitude' => 'nullable|numeric|between:-90,90',

            'longitude' => 'nullable|numeric|between:-180,180',

            'images' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $house = $client->houses()->create(
            $validator->validated()
        );

        return response()->json([
            'message' => 'House created successfully',
            'house' => $house
        ], 201);
    }
}