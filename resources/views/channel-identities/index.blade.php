@extends('layouts.app')
@section('title', 'Channel Identity — MoodTrack Studio')
@section('page-title', 'Channel Identity')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="page-header mb-0">
        <h1><i class="bi bi-broadcast-pin me-2" style="color: var(--mt-accent);"></i>Channel Identity</h1>
        <p>Manage your YouTube channel branding</p>
    </div>
    <a href="{{ route('channel-identities.create') }}" class="btn btn-mt-primary"><i class="bi bi-plus-lg me-1"></i> New Identity</a>
</div>

@if($identities->isEmpty())
    <div class="mt-card"><div class="card-body text-center py-5">
        <i class="bi bi-broadcast" style="font-size: 3rem; color: rgba(124, 58, 237, 0.3);"></i>
        <p class="mt-3" style="color: rgba(255,255,255,0.4);">Set up your channel identity for consistent branding.</p>
        <a href="{{ route('channel-identities.create') }}" class="btn btn-mt-primary mt-2"><i class="bi bi-plus-lg me-1"></i> Create Identity</a>
    </div></div>
@else
    <div class="row g-4">
        @foreach($identities as $identity)
        <div class="col-md-6">
            <div class="mt-card"><div class="card-body">
                <h5 class="fw-bold">{{ $identity->channel_name }}</h5>
                <small style="color: rgba(255,255,255,0.4);">{{ $identity->brand_style ?? 'No style set' }}</small>
                @if($identity->preferred_genres)
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        @foreach($identity->preferred_genres as $g)
                            <span class="badge-mt" style="background: rgba(124, 58, 237, 0.12); color: #a78bfa;">{{ $g }}</span>
                        @endforeach
                    </div>
                @endif
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('channel-identities.edit', $identity) }}" class="btn btn-sm btn-mt-glass"><i class="bi bi-pencil me-1"></i>Edit</a>
                    <form action="{{ route('channel-identities.destroy', $identity) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-mt-glass"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div></div>
        </div>
        @endforeach
    </div>
@endif
@endsection
