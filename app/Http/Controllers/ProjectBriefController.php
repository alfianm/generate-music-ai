<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\Project\ProjectBriefService;
use Illuminate\Http\Request;

class ProjectBriefController extends Controller
{
    public function store(Request $request, Project $project, ProjectBriefService $service)
    {
        $this->authorize('update', $project);

        try {
            $brief = $service->generate($project);
            return back()->with('success', 'Creative brief generated successfully!');
        } catch (\Throwable $e) {
            return back()->with('error', 'Brief generation failed: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'creative_brief' => ['required', 'string', 'max:5000'],
        ]);

        $project->update($validated);

        return back()->with('success', 'Creative brief saved successfully!');
    }
}
