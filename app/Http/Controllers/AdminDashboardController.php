<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Engineer;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $admin = $request->user();

        $stats = [
            'total_users' => User::count(),
            'total_clients' => User::where('role', 'client')->count(),
            'total_engineers' => Engineer::count(),
            'total_companies' => Company::count(),
            'total_projects' => Project::count(),
        ];

        $recentUsers = User::query()
            ->select(['name', 'role', 'created_at'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $projectOrderColumn = Schema::hasColumn('projects', 'created_at')
            ? 'created_at'
            : 'project_id';

        $recentProjects = Project::query()
            ->select(['project_id', 'service_type', 'status', 'created_at'])
            ->orderByDesc($projectOrderColumn)
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'adminName' => $admin?->name ?? 'Admin',
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentProjects' => $recentProjects,
        ]);
    }
}
