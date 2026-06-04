@extends('layouts.app')

@section('title', $project->title . ' — MoodTrack Studio')
@section('page-title', $project->title)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="page-header mb-0">
        <h1>{{ $project->title }}</h1>
        <div class="d-flex align-items-center gap-2 mt-1">
            <span class="badge bg-{{ $project->status_color }}">{{ $project->status_label }}</span>
            <small style="color: rgba(255,255,255,0.4);">{{ $project->genre }} · {{ $project->mood }}</small>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-mt-glass"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-mt-glass"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mt-tabs mb-0" role="tablist">
    @foreach(['overview', 'brief', 'music', 'thumbnail', 'metadata', 'quality', 'export', 'license'] as $t)
        <li class="nav-item">
            <a class="nav-link {{ $tab == $t ? 'active' : '' }}" href="{{ route('projects.show', ['project' => $project, 'tab' => $t]) }}">
                @switch($t)
                    @case('overview') <i class="bi bi-eye me-1"></i>Overview @break
                    @case('brief') <i class="bi bi-file-text me-1"></i>Brief @break
                    @case('music') <i class="bi bi-music-note me-1"></i>Music @break
                    @case('thumbnail') <i class="bi bi-image me-1"></i>Thumbnail @break
                    @case('metadata') <i class="bi bi-tags me-1"></i>Metadata @break
                    @case('quality') <i class="bi bi-shield-check me-1"></i>Quality @break
                    @case('export') <i class="bi bi-box-seam me-1"></i>Export @break
                    @case('license') <i class="bi bi-file-lock me-1"></i>License @break
                @endswitch
            </a>
        </li>
    @endforeach
</ul>

<div class="mt-card" style="border-top-left-radius: 0; border-top-right-radius: 0;">
    <div class="card-body p-4">
        @include('projects.tabs.' . $tab)
    </div>
</div>
@endsection
