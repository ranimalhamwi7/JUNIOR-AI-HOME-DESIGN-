<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\Vision\ProjectVision\ProjectVisionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class VisionController extends Controller
{
    public function generate(
        Request $request,
        int $projectId,
        ProjectVisionService $visionService
    ) {
        set_time_limit(360);

        $client = $request->user()->client;

        if (!$client) {
            abort(403);
        }

        $project = $client->projects()
            ->with([
                'house',
                'house.rooms',
                'house.propertyImages',
                'vision.images.room',
            ])
            ->where('project_id', $projectId)
            ->firstOrFail();

        try {
            $visionService->generate($project);

            return redirect()
                ->route('client.projects.show', $projectId)
                ->with('success', 'تم إنشاء الرؤية التصميمية بنجاح.');
        } catch (Throwable $exception) {
            Log::error('Project Vision generation failed', [
                'project_id' => $projectId,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('client.projects.show', $projectId)
                ->with('error', 'تعذر إنشاء الرؤية التصميمية. يرجى المحاولة مرة أخرى.');
        }
    }
}
