<?php

namespace App\Http\Controllers;

use App\Models\Export;
use App\Models\Project;
use App\Services\Export\ExportPackageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExportController extends Controller
{
    public function store(Request $request, Project $project, ExportPackageService $service)
    {
        $this->authorize('update', $project);

        // Verify quality gate passed
        $latestCheck = $project->latestQualityCheck;
        if (!$latestCheck || !$latestCheck->passed) {
            return back()->with('error', 'Quality gate must pass before exporting.');
        }

        if (!$project->selectedMusic || !$project->selectedThumbnail || !$project->selectedMetadata) {
            return back()->with('error', 'Please select music, thumbnail, and metadata before exporting.');
        }

        try {
            $project->update(['status' => Project::STATUS_EXPORTING]);
            $export = $service->create($project);

            return back()->with('success', 'Export package created successfully!');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to create export package. Please try again.');
        }
    }

    public function download(Project $project, Export $export)
    {
        $this->authorize('view', $project);

        if ($export->status !== 'completed' || !$export->zip_path) {
            return back()->with('error', 'Export is not ready for download.');
        }

        $path = storage_path('app/' . $export->zip_path);

        if (!file_exists($path)) {
            return back()->with('error', 'Export file not found.');
        }

        return response()->download($path, basename($export->zip_path));
    }
}
