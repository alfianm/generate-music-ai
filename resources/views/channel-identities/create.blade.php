@extends('layouts.app')
@section('title', 'Create Channel Identity — MoodTrack Studio')
@section('page-title', 'Create Channel Identity')

@section('content')
<div class="page-header"><h1><i class="bi bi-broadcast-pin me-2" style="color: var(--mt-accent);"></i>New Channel Identity</h1></div>

<form action="{{ route('channel-identities.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mt-card"><div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Channel Name <span class="text-danger">*</span></label>
                    <input type="text" name="channel_name" class="form-control @error('channel_name') is-invalid @enderror" value="{{ old('channel_name') }}" required>
                    @error('channel_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Brand Style</label>
                    <input type="text" name="brand_style" class="form-control" value="{{ old('brand_style') }}" placeholder="e.g. minimal, cozy, cinematic">
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Preferred Genres</label>
                        <input type="text" name="preferred_genres" class="form-control" value="{{ old('preferred_genres') }}" placeholder="lofi, ambient, jazz (comma separated)">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Moods</label>
                        <input type="text" name="preferred_moods" class="form-control" value="{{ old('preferred_moods') }}" placeholder="calm, rainy, focused">
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label">Title Format</label>
                    <input type="text" name="title_format" class="form-control" value="{{ old('title_format') }}" placeholder="e.g. {title} — {mood} {genre} for {use_case}">
                </div>
                <div class="mt-3">
                    <label class="form-label">Description Template</label>
                    <textarea name="description_template" class="form-control" rows="5">{{ old('description_template') }}</textarea>
                </div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <button type="submit" class="btn btn-mt-primary w-100 py-2"><i class="bi bi-check-lg me-1"></i> Create Identity</button>
            <a href="{{ route('channel-identities.index') }}" class="btn btn-mt-glass w-100 mt-2">Cancel</a>
        </div>
    </div>
</form>
@endsection
