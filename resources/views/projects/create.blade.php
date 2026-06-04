@extends('layouts.app')

@section('title', 'Create Project — MoodTrack Studio')
@section('page-title', 'Create Project')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-plus-circle me-2" style="color: var(--mt-primary);"></i>Create Project</h1>
    <p>Set up a new music production project</p>
</div>

<form action="{{ route('projects.store') }}" method="POST">
    @csrf

    <div class="row g-4">
        <!-- Basic Info -->
        <div class="col-lg-8">
            <div class="mt-card animate-fade-in animate-delay-1">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2" style="color: var(--mt-accent);"></i>Basic Info</h6>

                    <div class="mb-3">
                        <label class="form-label">Project Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="e.g. Rainy Coding Session Vol. 01" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Genre <span class="text-danger">*</span></label>
                            <select name="genre" class="form-select @error('genre') is-invalid @enderror" required>
                                <option value="">Select genre...</option>
                                @foreach(['lofi', 'ambient', 'chillhop', 'jazz', 'classical', 'electronic', 'synthwave', 'piano', 'acoustic', 'cinematic'] as $g)
                                    <option value="{{ $g }}" {{ old('genre') == $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
                                @endforeach
                            </select>
                            @error('genre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mood <span class="text-danger">*</span></label>
                            <input type="text" name="mood" class="form-control @error('mood') is-invalid @enderror"
                                   value="{{ old('mood') }}" placeholder="e.g. calm, rainy night" required>
                            @error('mood') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Use Case <span class="text-danger">*</span></label>
                            <select name="use_case" class="form-select @error('use_case') is-invalid @enderror" required>
                                <option value="">Select use case...</option>
                                @foreach(['study music', 'coding music', 'sleep music', 'relaxation', 'meditation', 'workout', 'background music', 'podcast intro', 'video background'] as $uc)
                                    <option value="{{ $uc }}" {{ old('use_case') == $uc ? 'selected' : '' }}>{{ ucfirst($uc) }}</option>
                                @endforeach
                            </select>
                            @error('use_case') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-card mt-4 animate-fade-in animate-delay-2">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-music-note me-2" style="color: var(--mt-primary);"></i>Music Direction</h6>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Duration (seconds) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_seconds" class="form-control @error('duration_seconds') is-invalid @enderror"
                                   value="{{ old('duration_seconds', 120) }}" min="30" max="600" required>
                            @error('duration_seconds') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">BPM</label>
                            <input type="number" name="bpm" class="form-control @error('bpm') is-invalid @enderror"
                                   value="{{ old('bpm', 76) }}" min="40" max="220">
                            @error('bpm') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Musical Key</label>
                            <select name="musical_key" class="form-select @error('musical_key') is-invalid @enderror">
                                <option value="">Select key...</option>
                                @foreach(['C major', 'C minor', 'D major', 'D minor', 'E major', 'E minor', 'F major', 'F minor', 'G major', 'G minor', 'A major', 'A minor', 'B major', 'B minor'] as $k)
                                    <option value="{{ $k }}" {{ old('musical_key') == $k ? 'selected' : '' }}>{{ $k }}</option>
                                @endforeach
                            </select>
                            @error('musical_key') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Instruments</label>
                        <input type="text" name="instruments" class="form-control @error('instruments') is-invalid @enderror"
                               value="{{ old('instruments') }}" placeholder="e.g. piano, bass, drums, synth (comma separated)">
                        @error('instruments') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small style="color: rgba(255,255,255,0.35);">Separate with commas</small>
                    </div>
                </div>
            </div>

            <div class="mt-card mt-4 animate-fade-in animate-delay-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-shield-exclamation me-2" style="color: #f59e0b;"></i>Safety</h6>

                    <div class="mb-3">
                        <label class="form-label">Negative Prompt</label>
                        <textarea name="negative_prompt" class="form-control @error('negative_prompt') is-invalid @enderror"
                                  rows="3" placeholder="Things to avoid in the generation...">{{ old('negative_prompt') }}</textarea>
                        @error('negative_prompt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="p-3 rounded-3" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.2);">
                        <small style="color: #fbbf24;">
                            <i class="bi bi-info-circle me-1"></i>
                            Avoid referencing real artists or copyrighted works. Describe musical characteristics instead.
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="mt-card animate-fade-in animate-delay-2">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge me-2" style="color: var(--mt-accent);"></i>Quick Guide</h6>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex gap-2 align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:28px;height:28px;background:rgba(124, 58, 237, 0.15);font-size:0.75rem;color:#a78bfa;">1</div>
                            <small style="color: rgba(255,255,255,0.6);">Fill in your project details</small>
                        </div>
                        <div class="d-flex gap-2 align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:28px;height:28px;background:rgba(124, 58, 237, 0.15);font-size:0.75rem;color:#a78bfa;">2</div>
                            <small style="color: rgba(255,255,255,0.6);">Generate a creative brief</small>
                        </div>
                        <div class="d-flex gap-2 align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:28px;height:28px;background:rgba(124, 58, 237, 0.15);font-size:0.75rem;color:#a78bfa;">3</div>
                            <small style="color: rgba(255,255,255,0.6);">Generate and select music</small>
                        </div>
                        <div class="d-flex gap-2 align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:28px;height:28px;background:rgba(124, 58, 237, 0.15);font-size:0.75rem;color:#a78bfa;">4</div>
                            <small style="color: rgba(255,255,255,0.6);">Generate thumbnail & metadata</small>
                        </div>
                        <div class="d-flex gap-2 align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:28px;height:28px;background:rgba(124, 58, 237, 0.15);font-size:0.75rem;color:#a78bfa;">5</div>
                            <small style="color: rgba(255,255,255,0.6);">Pass quality gate & export!</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-mt-primary w-100 py-2">
                    <i class="bi bi-plus-lg me-1"></i> Create Project
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
