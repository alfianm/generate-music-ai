@extends('layouts.app')

@section('title', 'Projects — MoodTrack Studio')
@section('page-title', 'Projects')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="page-header mb-0">
        <h1><i class="bi bi-folder2-open me-2" style="color: var(--mt-primary);"></i>Projects</h1>
        <p>Manage your music production projects</p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-mt-primary">
        <i class="bi bi-plus-lg me-1"></i> New Project
    </a>
</div>

<div class="mt-card animate-fade-in">
    <div class="card-body p-0">
        @if($projects->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-music-note-list" style="font-size: 3rem; color: rgba(124, 58, 237, 0.3);"></i>
                <p class="mt-3" style="color: rgba(255,255,255,0.4);">No projects yet. Create your first music project!</p>
                <a href="{{ route('projects.create') }}" class="btn btn-mt-primary mt-2">
                    <i class="bi bi-plus-lg me-1"></i> Create First Project
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table mt-table mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Genre</th>
                            <th>Mood</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                        <tr>
                            <td>
                                <a href="{{ route('projects.show', $project) }}" class="text-decoration-none fw-semibold" style="color: #e2e0f0;">
                                    {{ $project->title }}
                                </a>
                            </td>
                            <td><span class="badge-mt" style="background: rgba(124, 58, 237, 0.12); color: #a78bfa;">{{ $project->genre }}</span></td>
                            <td style="color: rgba(255,255,255,0.5); font-size: 0.85rem;">{{ $project->mood }}</td>
                            <td>
                                <span class="badge bg-{{ $project->status_color }}">{{ $project->status_label }}</span>
                            </td>
                            <td style="color: rgba(255,255,255,0.4); font-size: 0.85rem;">{{ $project->updated_at->diffForHumans() }}</td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-mt-glass" title="Open">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-mt-glass" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-mt-glass" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
