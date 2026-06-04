{{-- Thumbnail Tab --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="mt-card h-100" style="background: rgba(124,58,237,0.03); border: 1px solid rgba(124,58,237,0.1);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-stars me-2" style="color: var(--mt-primary);"></i>Refine Thumbnail Prompt</h6>
                <p class="small" style="color: rgba(255,255,255,0.5); line-height: 1.6;">
                    Enter a rough idea (e.g. "lonely astronaut in space") and the AI will expand it into a detailed, high-quality prompt.
                </p>

                <div class="mb-3">
                    <textarea id="thumb_instruction" class="form-control btn-mt-glass text-white border-0 py-2 px-3" rows="3" placeholder="Describe what you want to see..."></textarea>
                </div>
                <button type="button" class="btn btn-mt-primary w-100 py-2 mb-3" id="btn-refine-thumb">
                    <i class="bi bi-magic me-2"></i>Refine Prompt
                </button>

                <form action="{{ route('projects.thumbnail.store', $project) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="small fw-bold mb-2 d-block">FINAL PROMPT</label>
                        <textarea name="prompt" id="final_thumb_prompt" class="form-control btn-mt-glass text-white border-0 py-2 px-3" rows="4" required placeholder="The refined prompt will appear here..."></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <button type="submit" class="btn btn-mt-accent w-100 py-2">
                                <i class="bi bi-image me-2"></i>Generate Now
                            </button>
                        </div>
                        <div class="col-6">
                            <select name="style" class="form-select btn-mt-glass text-white border-0">
                                <option value="default">Default Style</option>
                                <option value="cinematic">Cinematic</option>
                                <option value="anime">Anime / Manga</option>
                                <option value="digital-art">Digital Art</option>
                                <option value="3d-render">3D Render</option>
                                <option value="minimalist">Minimalist</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mt-card h-100" style="border: 1px solid rgba(255,255,255,0.05);">
            <div class="card-body p-4 d-flex flex-column justify-content-center text-center">
                <i class="bi bi-info-circle mb-3" style="font-size: 2rem; color: var(--mt-primary);"></i>
                <h6 class="fw-bold mb-2">Tips for Better Thumbnails</h6>
                <ul class="list-unstyled small text-start mx-auto mt-2" style="color: rgba(255,255,255,0.5); max-width: 300px;">
                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-success"></i> Focus on a single central subject</li>
                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-success"></i> Use high-contrast color schemes</li>
                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-success"></i> Mention lighting: "Cinematic", "Neon"</li>
                    <li><i class="bi bi-check2-circle me-2 text-success"></i> Avoid small, busy details</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h6 class="fw-bold mb-0">Generated Variations</h6>
</div>

@if($project->thumbnailGenerations->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-image" style="font-size: 3rem; color: rgba(124, 58, 237, 0.3);"></i>
        <p class="mt-3" style="color: rgba(255,255,255,0.4);">No thumbnails generated yet.</p>
    </div>
@else
    <div class="row g-3">
        @foreach($project->thumbnailGenerations as $thumb)
            <div class="col-md-4">
                <div class="p-3 rounded-3 {{ $thumb->is_selected ? 'border border-success' : '' }}" style="background: var(--mt-surface-2);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge bg-{{ $thumb->status === 'completed' ? 'success' : ($thumb->status === 'failed' ? 'danger' : 'warning') }}">
                            {{ ucfirst($thumb->status) }}
                        </span>
                        @if($thumb->is_selected)
                            <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Selected</span>
                        @endif
                    </div>

                    <div class="mb-2 rounded-2 overflow-hidden position-relative" style="aspect-ratio: 16/9; background: var(--mt-surface-3);">
                        @if($thumb->image_path)
                            <img src="{{ Storage::disk($thumb->image_disk ?? 'public')->url($thumb->image_path) }}" 
                                 class="w-100 h-100 object-fit-cover" 
                                 alt="Thumbnail"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="display: none; background: linear-gradient(135deg, #1a1130, #2a1f50); color: rgba(255,255,255,0.3);">
                                <div class="text-center">
                                    <i class="bi bi-image" style="font-size: 2rem;"></i>
                                    <div class="small mt-1">Preview not found</div>
                                </div>
                            </div>
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: var(--mt-surface-3); color: rgba(255,255,255,0.2);">
                                <i class="bi bi-image" style="font-size: 2rem;"></i>
                            </div>
                        @endif
                    </div>

                    @if($thumb->quality_score)
                        <div class="mb-2">
                            <small style="color: rgba(255,255,255,0.4);">Quality: <span class="fw-bold" style="color: {{ $thumb->quality_score >= 70 ? '#10b981' : '#f59e0b' }};">{{ $thumb->quality_score }}</span></small>
                        </div>
                    @endif

                    @if($thumb->status === 'completed' && !$thumb->is_selected)
                        <div class="d-flex gap-2">
                            <form action="{{ route('projects.thumbnail.select', [$project, $thumb]) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-mt-accent w-100">
                                    <i class="bi bi-check-lg me-1"></i> Select
                                </button>
                            </form>
                            <form action="{{ route('projects.thumbnail.destroy', [$project, $thumb]) }}" method="POST" class="delete-thumb-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-mt-glass text-danger delete-thumb-btn">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @elseif($thumb->status === 'failed' || (!$thumb->is_selected && $thumb->status !== 'pending'))
                        <form action="{{ route('projects.thumbnail.destroy', [$project, $thumb]) }}" method="POST" class="delete-thumb-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-mt-glass text-danger w-100 delete-thumb-btn">
                                <i class="bi bi-trash me-1"></i> Delete Failed
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnRefine = document.getElementById('btn-refine-thumb');
    const inputInstruction = document.getElementById('thumb_instruction');
    const finalPrompt = document.getElementById('final_thumb_prompt');
    
    if (btnRefine) {
        btnRefine.addEventListener('click', function() {
            const instruction = inputInstruction.value;
            if (!instruction) {
                Swal.fire('Wait!', 'Please enter what you want to see first.', 'info');
                return;
            }
            
            btnRefine.disabled = true;
            btnRefine.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Refining...';
            
            fetch("{{ route('projects.generate-thumbnail-prompt', $project) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ instruction: instruction })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    finalPrompt.value = data.prompt;
                    Swal.fire({
                        title: 'Success!',
                        text: 'Prompt refined successfully.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to refine prompt.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'An unexpected error occurred.', 'error');
            })
            .finally(() => {
                btnRefine.disabled = false;
                btnRefine.innerHTML = '<i class="bi bi-magic me-2"></i>Refine Prompt';
            });
        });
    }

    const deleteButtons = document.querySelectorAll('.delete-thumb-btn');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('.delete-thumb-form');
            
            Swal.fire({
                title: 'Are you sure?',
                text: "This thumbnail will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush
