<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\House;
use App\Models\Project;
use App\Models\Room;
use App\Models\HouseImage;

class CreateProjectController extends Controller
{
    public function store(Request $request)
    {
        $payload = json_decode(
            $request->project_payload,
            true
        );

        $client = auth()->user()->client;

        // إنشاء البيت
        $house = $client->houses()->create([
            'area' => $payload['area'] ?? 0,
            'number_of_rooms' => $payload['numberofrooms'] ?? 0,
            'location' => $payload['location'] ?? null,
            'latitude' => $payload['latitude'] ?? null,
            'longitude' => $payload['longitude'] ?? null,
            'property_condition' =>
            $payload['property_condition'] === 'New House'
                ? 'new_house'
                : 'needs_renovation',
            'house_condition' => $payload['house_condition'] ?? null,
            'finishing_status' =>
            match ($payload['finishing_status']) {
                'Shell' => 'shell',
                'Semi Finished' => 'semi_finished',
                'Finished' => 'finished',
                default => 'shell',
            },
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

        // حفظ الغرف
        foreach (($payload['rooms'] ?? []) as $room) {

            $house->rooms()->create([
                'room_type' => $room['room_type'] ?? '',
                'length' => $room['length_m'] ?? 0,
                'width' => $room['width_m'] ?? 0,
                'area' => $room['calculated_area_m2'] ?? 0,
                'details' => $room['details'] ?? null,
            ]);
        }




        // حفظ الصور

        if ($request->hasFile('house_photos')) {

            foreach ($request->file('house_photos') as $image) {

                $path = $image->store(
                    'house-images',
                    'public'
                );
                $house->propertyImages()->create([
                    'image_path' => $path,
                    'property_condition' =>
                    $payload['property_condition'] === 'New House'
                        ? 'new_house'
                        : 'needs_renovation',
                ]);
            }
        }
        return redirect()->route(
            'client.projects.show',
            $project->project_id
        );
    }
}
