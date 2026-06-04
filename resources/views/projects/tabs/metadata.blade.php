{{-- Metadata Tab --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <h6 class="fw-bold mb-0"><i class="bi bi-tags me-2" style="color: var(--mt-primary);"></i>YouTube Metadata</h6>
    <form action="{{ route('projects.generate-metadata', $project) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm btn-mt-primary">
            <i class="bi bi-stars me-1"></i> Generate Metadata
        </button>
    </form>
</div>

@if($project->metadataGenerations->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-tags" style="font-size: 3rem; color: rgba(124, 58, 237, 0.3);"></i>
        <p class="mt-3" style="color: rgba(255,255,255,0.4);">No metadata generated yet.</p>
    </div>
@else
    @foreach($project->metadataGenerations as $meta)
        <div class="p-3 rounded-3 mb-3 {{ $meta->is_selected ? 'border border-success' : '' }}" style="background: var(--mt-surface-2);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge bg-{{ $meta->is_selected ? 'success' : 'secondary' }}">
                    {{ $meta->is_selected ? 'Selected' : 'Draft' }}
                </span>
                @if($meta->metadata_score)
                    <small style="color: {{ $meta->metadata_score >= 70 ? '#10b981' : '#f59e0b' }};">Score: {{ $meta->metadata_score }}</small>
                @endif
            </div>

            <form action="{{ route('projects.metadata.update', [$project, $meta]) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-2">
                    <label class="form-label">YouTube Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $meta->title }}" maxlength="100">
                </div>
                <div class="mb-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5">{{ $meta->description }}</textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">Tags</label>
                    <input type="text" name="tags" class="form-control" value="{{ is_array($meta->tags) ? implode(', ', $meta->tags) : '' }}">
                    <small style="color: rgba(255,255,255,0.35);">Comma separated</small>
                </div>

                @if($meta->warnings && count($meta->warnings) > 0)
                    <div class="p-2 rounded mb-2" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2);">
                        @foreach($meta->warnings as $w)
                            <small style="color: #fbbf24;"><i class="bi bi-exclamation-triangle me-1"></i>{{ $w }}</small><br>
                        @endforeach
                    </div>
                @endif

                <div class="d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-sm btn-mt-accent">
                        <i class="bi bi-check-lg me-1"></i> Save
                    </button>
                    @if(!$meta->is_selected)
                        </form>
                        <form action="{{ route('projects.metadata.select', [$project, $meta]) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-mt-primary">
                                <i class="bi bi-check-circle me-1"></i> Select
                            </button>
                        </form>
                    @else
                        </form>
                    @endif
                </div>
        </div>
    @endforeach
@endif
