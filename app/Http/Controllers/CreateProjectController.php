<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateProjectController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project_payload' => ['required', 'string'],
            'house_photos' => ['nullable', 'array', 'max:4'],
            'house_photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $payload = json_decode($request->input('project_payload'), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
            throw ValidationException::withMessages([
                'project_payload' => ['The project_payload field must be valid JSON.'],
            ]);
        }

        validator($payload, [
            'area' => ['required', 'numeric', 'gt:0'],
            'numberofrooms' => ['required', 'integer', 'min:1'],
            'rooms' => ['required', 'array', 'min:1'],
            'rooms.*.room_type' => ['required', 'string'],
            'rooms.*.length_m' => ['required', 'numeric', 'gt:0'],
            'rooms.*.width_m' => ['required', 'numeric', 'gt:0'],
            'rooms.*.calculated_area_m2' => ['nullable', 'numeric', 'min:0'],
            'rooms.*.details' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'location_name' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'property_condition' => ['nullable', 'string'],
            'house_condition' => ['nullable', 'string'],
            'finishing_status' => ['nullable', 'string'],
            'floor_type' => ['nullable', 'string'],
            'preferred_style' => ['nullable', 'string'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'project_goal' => ['nullable', 'string'],
            'service_type' => ['nullable', 'string'],
        ])->validate();

        $area = (float) $payload['area'];
        $numberOfRooms = (int) $payload['numberofrooms'];
        $rooms = $payload['rooms'];

        if (count($rooms) !== $numberOfRooms) {
            throw ValidationException::withMessages([
                'rooms' => ['The number of rooms must match numberofrooms.'],
            ]);
        }

        $calculatedRooms = [];
        $totalRoomsArea = 0.0;

        foreach ($rooms as $index => $room) {
            $length = (float) $room['length_m'];
            $width = (float) $room['width_m'];
            $roomArea = round($length * $width, 2);

            $totalRoomsArea += $roomArea;
            $calculatedRooms[] = [
                'room_type' => $room['room_type'],
                'length' => $length,
                'width' => $width,
                'area' => $roomArea,
                'details' => $room['details'] ?? null,
            ];
        }

        $totalRoomsArea = round($totalRoomsArea, 2);

        if ($totalRoomsArea > $area) {
            $excessArea = round($totalRoomsArea - $area, 2);

            throw ValidationException::withMessages([
                'rooms' => [
                    "The combined room area exceeds the total property area by {$excessArea} m². Please adjust the room dimensions.",
                ],
            ]);
        }

        $client = auth()->user()->client;
        $propertyConditionDb = ($payload['property_condition'] ?? null) === 'New House'
            ? 'new_house'
            : 'needs_renovation';

        $finishingStatusDb = match ($payload['finishing_status'] ?? null) {
            'Shell' => 'shell',
            'Semi Finished' => 'semi_finished',
            'Finished' => 'finished',
            default => 'shell',
        };

        $storedPaths = [];

        try {
            $project = DB::transaction(function () use (
                $request,
                $client,
                $payload,
                $area,
                $numberOfRooms,
                $calculatedRooms,
                $propertyConditionDb,
                $finishingStatusDb,
                &$storedPaths
            ) {
                // إنشاء البيت
                $house = $client->houses()->create([
                    'area' => $area,
                    'number_of_rooms' => $numberOfRooms,
                    'location' => $payload['location'] ?? null,
                    'latitude' => $payload['latitude'] ?? null,
                    'longitude' => $payload['longitude'] ?? null,
                    'property_condition' => $propertyConditionDb,
                    'house_condition' => $payload['house_condition'] ?? null,
                    'finishing_status' => $finishingStatusDb,
                    'floor_type' => $payload['floor_type'] ?? null,
                    'preferred_style' => $payload['preferred_style'] ?? null,
                    'city' => $payload['location_name'] ?? 'Unknown',
                    'client_id' => $client->client_id,
                ]);

                // إنشاء المشروع
                $project = $house->projects()->create([
                    'client_id' => $client->client_id,
                    'budget' => $payload['budget'] ?? 0,
                    'project_goal' => $payload['project_goal'] ?? '',
                    'service_type' => $payload['service_type'] ?? '',
                ]);

                // حفظ الغرف بالمساحة المحسوبة في الباك-إند
                foreach ($calculatedRooms as $room) {
                    $house->rooms()->create($room);
                }

                // حفظ الصور (اختيارية وبحد أقصى 4 صور)
                if ($request->hasFile('house_photos')) {
                    foreach ($request->file('house_photos') as $image) {
                        $path = $image->store('house-images', 'public');
                        $storedPaths[] = $path;

                        $house->propertyImages()->create([
                            'image_path' => $path,
                            'property_condition' => $propertyConditionDb,
                        ]);
                    }
                }

                return $project;
            });
        } catch (\Throwable $e) {
            if (!empty($storedPaths)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($storedPaths);
            }
            throw $e;
        }

        return redirect()->route('client.projects.show', $project->project_id);
    }
}
