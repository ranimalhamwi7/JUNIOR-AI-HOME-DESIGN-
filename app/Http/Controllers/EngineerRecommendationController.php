<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Engineer;
use App\Services\AI\GeminiRecommendationService;

class EngineerRecommendationController extends Controller
{
    protected $geminiRecommendationService;

    public function __construct(GeminiRecommendationService $geminiRecommendationService)
    {
        $this->geminiRecommendationService = $geminiRecommendationService;
    }

    public function index(Request $request, $projectId)
    {
        $client = $request->user()->client;

        if (!$client) {
            return response()->json([
                'message' => 'Client profile not found'
            ], 404);
        }

        $project = Project::with('house')
            ->where('project_id', $projectId)
            ->where('client_id', $client->client_id)
            ->first();

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        $validated = $request->validate([
            'limit' => 'sometimes|integer|min:1|max:50',
        ]);

        $limit = $validated['limit'] ?? 5;

        $projectData = [
            'project_goal' => $project->project_goal,
            'service_type' => $project->service_type,
            'preferred_style' => $project->house->preferred_style ?? null,
            'area' => $project->house->area ?? null,
            'number_of_rooms' => $project->house->number_of_rooms ?? null,
        ];

        $projectText = strtolower(
            ($project->service_type ?? '') . ' ' .
            ($project->project_goal ?? '')
        );

        $projectTokens = $this->getTokens($projectText);

        $engineers = Engineer::with('user')
            ->whereDoesntHave('projects', function ($query) use ($projectId) {
                $query->where('projects.project_id', $projectId);
            })
            ->get();

        $recommendations = $engineers->map(function ($engineer) use (
            $projectTokens,
            $projectData
        ) {
            $specializationTokens = $this->getTokens(
                $engineer->specialization ?? ''
            );

            $specializationMatch = $this->matchPercentage(
                $specializationTokens,
                $projectTokens
            );

            $portfolioTokens = $this->getTokens(
                $engineer->portfolio_description ?? ''
            );

            $portfolioMatch = $this->matchPercentage(
                $portfolioTokens,
                $projectTokens
            );

            $experienceYears = max(0, $engineer->experience_years ?? 0);

            $experienceScore = min($experienceYears / 10, 1) * 20;

            $currentScore = round(
                ($specializationMatch * 0.50) +
                ($portfolioMatch * 0.30) +
                $experienceScore,
                2
            );

            $engineerData = [
                'specialization' => $engineer->specialization,
                'experience_years' => $experienceYears,
                'portfolio_description' => $engineer->portfolio_description,
            ];

            try {
                $aiResult = $this->geminiRecommendationService
                    ->analyzeEngineerMatch($projectData, $engineerData);

                $geminiScore = $aiResult['compatibility_score'];

                $finalScore = round(
                    ($geminiScore * 0.70) +
                    ($currentScore * 0.30),
                    2
                );

                $reasons = $aiResult['reasons'];

            } catch (\Throwable $e) {
                $finalScore = $currentScore;

                $reasons = [
                    'AI analysis was unavailable; the traditional matching score was used.'
                ];
            }

            return [
                'engineer_id' => $engineer->engineer_id,
                'name' => $engineer->user->name ?? null,
                'specialization' => $engineer->specialization,
                'experience_years' => $experienceYears,
                'portfolio_description' => $engineer->portfolio_description,
                'compatibility_percentage' => $finalScore,
                'reasons' => $reasons,
            ];
        });

        $recommendations = $recommendations
            ->sortByDesc('compatibility_percentage')
            ->values();

        return response()->json([
            'message' => 'Engineer recommendations retrieved successfully',
            'project_id' => $project->project_id,
            'total_engineers' => $recommendations->count(),
            'recommendations' => $recommendations->take($limit)->values(),
        ], 200);
    }

    private function getTokens($text)
    {
        $stopWords = [
            'and', 'or', 'the', 'a', 'an', 'of', 'in',
            'for', 'with', 'to', 'is', 'are', 'project'
        ];

        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text);

        $tokens = preg_split('/\s+/', trim($text));

        return array_values(array_unique(array_filter(
            $tokens,
            function ($token) use ($stopWords) {
                return $token !== '' && !in_array($token, $stopWords);
            }
        )));
    }

    private function matchPercentage(array $sourceTokens, array $targetTokens)
    {
        if (empty($sourceTokens) || empty($targetTokens)) {
            return 0;
        }

        $matches = array_intersect($sourceTokens, $targetTokens);

        return (count($matches) / count($sourceTokens)) * 100;
    }
}