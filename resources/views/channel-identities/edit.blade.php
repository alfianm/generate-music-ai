@extends('layouts.app')
@section('title', 'Edit Channel Identity — MoodTrack Studio')
@section('page-title', 'Edit Channel Identity')

@section('content')
<div class="page-header"><h1><i class="bi bi-pencil me-2" style="color: var(--mt-accent);"></i>Edit Channel Identity</h1></div>

<form action="{{ route('channel-identities.update', $channelIdentity) }}" method="POST">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mt-card"><div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Channel Name <span class="text-danger">*</span></label>
                    <input type="text" name="channel_name" class="form-control" value="{{ old('channel_name', $channelIdentity->channel_name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Brand Style</label>
                    <input type="text" name="brand_style" class="form-control" value="{{ old('brand_style', $channelIdentity->brand_style) }}">
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Preferred Genres</label>
                        <input type="text" name="preferred_genres" class="form-control" value="{{ old('preferred_genres', is_array($channelIdentity->preferred_genres) ? implode(', ', $channelIdentity->preferred_genres) : '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Moods</label>
                        <input type="text" name="preferred_moods" class="form-control" value="{{ old('preferred_moods', is_array($channelIdentity->preferred_moods) ? implode(', ', $channelIdentity->preferred_moods) : '') }}">
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label">Title Format</label>
                    <input type="text" name="title_format" class="form-control" value="{{ old('title_format', $channelIdentity->title_format) }}">
                </div>
                <div class="mt-3">
                    <label class="form-label">Description Template</label>
                    <textarea name="description_template" class="form-control" rows="5">{{ old('description_template', $channelIdentity->description_template) }}</textarea>
                </div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <button type="submit" class="btn btn-mt-primary w-100 py-2"><i class="bi bi-check-lg me-1"></i> Update</button>
            <a href="{{ route('channel-identities.index') }}" class="btn btn-mt-glass w-100 mt-2">Cancel</a>
        </div>
    </div>
</form>
@endsection
