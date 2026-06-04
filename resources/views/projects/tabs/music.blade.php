{{-- Music Tab --}}
<div class="row g-4">
    <div class="col-lg-5">
        <div class="mt-card h-100" style="background: rgba(124,58,237,0.03); border: 1px solid rgba(124,58,237,0.1);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-stars me-2" style="color: var(--mt-primary);"></i>Generate AI Music Prompt</h6>
                <p class="small" style="color: rgba(255,255,255,0.5); line-height: 1.6;">
                    Transform your creative brief into a high-quality prompt optimized for models like Gemini, Suno, or Udio. 
                    Copy the result and use it to generate your track manually.
                </p>

                <form action="{{ route('projects.generate-music-prompt', $project) }}" method="POST" class="mt-4">
                    @csrf
                    <div class="mb-3">
                        <label for="music_instruction" class="small fw-bold mb-2 d-block">SPECIFIC INSTRUCTIONS (OPTIONAL)</label>
                        <textarea name="instruction" id="music_instruction" class="form-control btn-mt-glass text-white border-0 py-2 px-3" rows="3" placeholder="e.g. Add some lo-fi beats, keep it melancholic, use acoustic guitar..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-mt-primary w-100 py-2">
                        <i class="bi bi-magic me-2"></i>Generate AI Prompt
                    </button>
                </form>

                <div class="mt-4 pt-4 border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                    <h6 class="small fw-bold mb-3">DIRECT AI GENERATION (LYRIA)</h6>
                    <form action="{{ route('projects.generate-music-audio', $project) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-mt-glass w-100 py-2 text-info border-info" style="--bs-border-opacity: .2;">
                            <i class="bi bi-music-note-list me-2"></i>Generate Actual Music
                        </button>
                    </form>
                    <p class="x-small mt-2 mb-0" style="color: rgba(255,255,255,0.3); font-size: 0.7rem;">
                        <i class="bi bi-info-circle me-1"></i>Uses <strong>yep-lyria-3-pro</strong>. Ensure your YepAPI account has credits.
                    </p>
                </div>

                @php $latestPrompt = $project->musicGenerations()->where('status', 'prompt_ready')->latest()->first(); @endphp
                
                @if($latestPrompt)
                    <div class="mt-4 pt-4 border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                        <label class="small fw-bold mb-2 d-block">LATEST GENERATED PROMPT</label>
                        <div class="p-3 rounded-3 position-relative" style="background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.05);">
                            <div id="music-prompt-text" class="small" style="max-height: 200px; overflow-y: auto; color: rgba(255,255,255,0.8); white-space: pre-wrap;">{{ $latestPrompt->prompt }}</div>
                            <button class="btn btn-sm btn-mt-glass position-absolute top-0 end-0 m-2" onclick="copyToClipboard('music-prompt-text', this)">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="mt-card h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4"><i class="bi bi-cloud-upload me-2" style="color: var(--mt-accent);"></i>Upload Your Generated Track</h6>
                
                @if($project->musicGenerations()->where('status', 'ready')->count() > 0)
                    <div class="mb-4">
                        <label class="small fw-bold mb-3 d-block">ACTIVE TRACK</label>
                        @foreach($project->musicGenerations()->where('status', 'ready')->get() as $music)
                            <div class="p-3 rounded-4 mb-3 d-flex align-items-center gap-3" style="background: var(--mt-surface-2); border: 1px solid {{ $music->is_selected ? 'rgba(16,185,129,0.3)' : 'rgba(255,255,255,0.05)' }};">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(124,58,237,0.1); color: var(--mt-primary);">
                                    <i class="bi bi-play-fill" style="font-size: 1.5rem;"></i>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-bold small text-truncate">Track Version {{ $loop->iteration }}</div>
                                    <div class="small" style="color: rgba(255,255,255,0.4);">{{ strtoupper(str_replace('audio/', '', $music->audio_mime)) }} · {{ round($music->audio_size / 1024 / 1024, 2) }} MB</div>
                                </div>
                                <div class="d-flex gap-2">
                                    @if(!$music->is_selected)
                                        <form action="{{ route('projects.music.select', [$project, $music]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-mt-glass text-success"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                    @else
                                        <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i>Active</span>
                                    @endif
                                </div>
                            </div>
                            @if($music->is_selected && $music->audio_path)
                                <audio controls class="w-100 mt-2 mb-4" style="height: 35px; border-radius: 50px;">
                                    <source src="{{ Storage::url($music->audio_path) }}" type="{{ $music->audio_mime }}">
                                </audio>
                            @endif
                        @endforeach
                    </div>
                @endif

                <div class="mt-4 p-4 rounded-4 text-center" style="border: 2px dashed rgba(255,255,255,0.1); background: rgba(255,255,255,0.02);">
                    <form action="{{ route('projects.upload-music', $project) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="audio_file" id="audio_file" class="d-none" accept="audio/*" onchange="this.form.submit()">
                        <label for="audio_file" class="cursor-pointer">
                            <i class="bi bi-music-note-beamed" style="font-size: 2.5rem; color: rgba(124, 58, 237, 0.4);"></i>
                            <div class="mt-3 fw-bold">Click to Upload MP3/WAV</div>
                            <p class="small mb-0" style="color: rgba(255,255,255,0.4);">Drag and drop also supported (Max 20MB)</p>
                        </label>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(elementId, btn) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const text = element.innerText || element.textContent;
        
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                showSuccessState(btn);
            }).catch(err => {
                console.error('Failed to copy: ', err);
                fallbackCopyTextToClipboard(text, btn);
            });
        } else {
            fallbackCopyTextToClipboard(text, btn);
        }
    }

    function fallbackCopyTextToClipboard(text, btn) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        textArea.style.top = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            showSuccessState(btn);
        } catch (err) {
            console.error('Fallback: Oops, unable to copy', err);
        }
        document.body.removeChild(textArea);
    }

    function showSuccessState(btn) {
        const originalIcon = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check-lg"></i>';
        btn.classList.add('btn-mt-accent');
        btn.classList.replace('btn-mt-glass', 'btn-success');
        
        setTimeout(() => {
            btn.innerHTML = originalIcon;
            btn.classList.remove('btn-mt-accent');
            btn.classList.replace('btn-success', 'btn-mt-glass');
        }, 2000);
    }
</script>
