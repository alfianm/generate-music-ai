@extends('layouts.app')
@section('title', 'Edit ' . $project->title . ' — MoodTrack Studio')
@section('page-title', 'Edit Project')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-pencil me-2" style="color: var(--mt-primary);"></i>Edit Project</h1>
</div>

<form action="{{ route('projects.update', $project) }}" method="POST">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mt-card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $project->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Genre <span class="text-danger">*</span></label>
                            <select name="genre" class="form-select" required>
                                @foreach(['lofi','ambient','chillhop','jazz','classical','electronic','synthwave','piano','acoustic','cinematic'] as $g)
                                    <option value="{{ $g }}" {{ old('genre', $project->genre) == $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mood <span class="text-danger">*</span></label>
                            <input type="text" name="mood" class="form-control" value="{{ old('mood', $project->mood) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Use Case <span class="text-danger">*</span></label>
                            <select name="use_case" class="form-select" required>
                                @foreach(['study music','coding music','sleep music','relaxation','meditation','workout','background music','podcast intro','video background'] as $uc)
                                    <option value="{{ $uc }}" {{ old('use_case', $project->use_case) == $uc ? 'selected' : '' }}>{{ ucfirst($uc) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label class="form-label">Duration (seconds)</label>
                            <input type="number" name="duration_seconds" class="form-control" value="{{ old('duration_seconds', $project->duration_seconds) }}" min="30" max="600" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">BPM</label>
                            <input type="number" name="bpm" class="form-control" value="{{ old('bpm', $project->bpm) }}" min="40" max="220">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Key</label>
                            <select name="musical_key" class="form-select">
                                <option value="">—</option>
                                @foreach(['C major','C minor','D major','D minor','E major','E minor','F major','F minor','G major','G minor','A major','A minor','B major','B minor'] as $k)
                                    <option value="{{ $k }}" {{ old('musical_key', $project->musical_key) == $k ? 'selected' : '' }}>{{ $k }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Instruments</label>
                        <input type="text" name="instruments" class="form-control" value="{{ old('instruments', is_array($project->instruments) ? implode(', ', $project->instruments) : '') }}">
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Negative Prompt</label>
                        <textarea name="negative_prompt" class="form-control" rows="3">{{ old('negative_prompt', $project->negative_prompt) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <button type="submit" class="btn btn-mt-primary w-100 py-2"><i class="bi bi-check-lg me-1"></i> Update Project</button>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-mt-glass w-100 mt-2">Cancel</a>
        </div>
    </div>
</form>
@endsection
