{{-- Creative Brief Tab --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="fw-bold mb-0"><i class="bi bi-file-text me-2" style="color: var(--mt-accent);"></i>Creative Brief</h6>
    <form action="{{ route('projects.generate-brief', $project) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm btn-mt-primary">
            <i class="bi bi-stars me-1"></i> Generate Brief
        </button>
    </form>
</div>

@if($project->creative_brief)
    <form action="{{ route('projects.save-brief', $project) }}" method="POST">
        @csrf @method('PUT')
        <textarea name="creative_brief" class="form-control mb-3" rows="15" style="font-family: 'JetBrains Mono', monospace; font-size: 0.85rem;">{{ $project->creative_brief }}</textarea>
        <button type="submit" class="btn btn-mt-accent">
            <i class="bi bi-check-lg me-1"></i> Save Brief
        </button>
    </form>
@else
    <div class="text-center py-5">
        <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: rgba(124, 58, 237, 0.3);"></i>
        <p class="mt-3" style="color: rgba(255,255,255,0.4);">No creative brief yet. Generate one based on your project settings.</p>
    </div>
@endif
