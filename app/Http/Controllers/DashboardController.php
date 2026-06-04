<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $user->projects()->latest()->get();

        $totalProjects = $projects->count();
        $totalMusic = \App\Models\MusicGeneration::whereIn('project_id', $projects->pluck('id'))->count();
        $totalExports = \App\Models\Export::whereIn('project_id', $projects->pluck('id'))
            ->where('status', 'completed')->count();
        $readyToExport = $projects->where('status', Project::STATUS_READY_TO_EXPORT)->count();

        $avgQuality = \App\Models\QualityCheck::whereIn('project_id', $projects->pluck('id'))
            ->whereNotNull('overall_score')->avg('overall_score');

        $recentProjects = $user->projects()->latest()->limit(5)->get();

        $projectsByStatus = $projects->groupBy('status')->map->count();

        return view('dashboard', compact(
            'totalProjects',
            'totalMusic',
            'totalExports',
            'readyToExport',
            'avgQuality',
            'recentProjects',
            'projectsByStatus'
        ));
    }
}
