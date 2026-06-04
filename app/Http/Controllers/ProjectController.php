<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Auth::user()->projects()->latest()->paginate(10);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'genre' => ['required', 'string', 'max:80'],
            'mood' => ['required', 'string', 'max:120'],
            'duration_seconds' => ['required', 'integer', 'min:30', 'max:600'],
            'bpm' => ['nullable', 'integer', 'min:40', 'max:220'],
            'musical_key' => ['nullable', 'string', 'max:20'],
            'instruments' => ['nullable', 'string'],
            'use_case' => ['required', 'string', 'max:80'],
            'negative_prompt' => ['nullable', 'string', 'max:1000'],
        ]);

        // Convert instruments string to array
        if (!empty($validated['instruments'])) {
            $validated['instruments'] = array_map('trim', explode(',', $validated['instruments']));
        }

        $validated['user_id'] = Auth::id();
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);

        $project = Project::create($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created successfully!');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'musicGenerations',
            'thumbnailGenerations',
            'metadataGenerations',
            'qualityChecks',
            'licenseLedgers',
            'exports',
            'selectedMusic',
            'selectedThumbnail',
            'selectedMetadata',
            'latestQualityCheck',
        ]);

        $tab = request('tab', 'overview');

        return view('projects.show', compact('project', 'tab'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'genre' => ['required', 'string', 'max:80'],
            'mood' => ['required', 'string', 'max:120'],
            'duration_seconds' => ['required', 'integer', 'min:30', 'max:600'],
            'bpm' => ['nullable', 'integer', 'min:40', 'max:220'],
            'musical_key' => ['nullable', 'string', 'max:20'],
            'instruments' => ['nullable', 'string'],
            'use_case' => ['required', 'string', 'max:80'],
            'negative_prompt' => ['nullable', 'string', 'max:1000'],
        ]);

        if (!empty($validated['instruments'])) {
            $validated['instruments'] = array_map('trim', explode(',', $validated['instruments']));
        }

        $project->update($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
