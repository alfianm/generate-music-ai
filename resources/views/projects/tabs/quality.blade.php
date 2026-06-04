{{-- Quality Gate Tab --}}
<h6 class="fw-bold mb-4"><i class="bi bi-shield-check me-2" style="color: #10b981;"></i>Quality Gate</h6>

@if($project->latestQualityCheck)
    @php $qc = $project->latestQualityCheck; @endphp
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="text-center p-4 rounded-3" style="background: var(--mt-surface-2);">
                <div style="font-size: 2.5rem; font-weight: 700; color: {{ $qc->overall_score >= 70 ? '#10b981' : '#f59e0b' }};">{{ number_format($qc->overall_score, 1) }}</div>
                <small style="color: rgba(255,255,255,0.4);">Overall Score</small>
                <div class="mt-2"><span class="badge bg-{{ $qc->passed ? 'success' : 'warning' }}">{{ $qc->passed ? 'PASSED' : 'NOT PASSED' }}</span></div>
            </div>
        </div>
        <div class="col-md-8">
            @foreach(['Originality' => $qc->originality_score, 'Repetition' => $qc->repetition_score, 'Dynamic Range' => $qc->dynamic_range_score, 'Loop Smoothness' => $qc->loop_smoothness_score] as $label => $val)
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div style="width:130px;font-size:0.8rem;color:rgba(255,255,255,0.5);">{{ $label }}</div>
                    <div class="flex-grow-1 mt-progress" style="height:6px;"><div class="progress-bar" style="width:{{ $val }}%"></div></div>
                    <div style="width:35px;font-size:0.8rem;font-weight:600;">{{ number_format($val, 0) }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<hr style="border-color: var(--mt-border);">
<h6 class="fw-bold mb-3"><i class="bi bi-list-check me-2"></i>Manual Checklist</h6>

<form action="{{ route('projects.quality-check', $project) }}" method="POST">
    @csrf
    @php
        $items = [
            'listened_track' => 'Saya sudah mendengarkan track ini.',
            'not_famous_song' => 'Track ini tidak terdengar seperti lagu terkenal.',
            'no_artist_reference' => 'Track tidak memakai nama artis terkenal.',
            'no_vocal_clone' => 'Track tidak mengandung vocal clone.',
            'no_copyrighted_thumbnail' => 'Thumbnail tidak menggunakan karakter copyrighted.',
            'no_misleading_metadata' => 'Metadata tidak misleading.',
            'understood_review_needed' => 'Saya memahami hasil perlu dicek sebelum upload.',
        ];
        $existing = $project->latestQualityCheck?->checklist ?? [];
    @endphp
    @foreach($items as $key => $label)
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="checklist[{{ $key }}]" value="1" id="cl_{{ $key }}" {{ ($existing[$key] ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="cl_{{ $key }}" style="font-size:0.875rem;color:rgba(255,255,255,0.7);">{{ $label }}</label>
        </div>
    @endforeach
    <button type="submit" class="btn btn-mt-primary mt-3"><i class="bi bi-shield-check me-1"></i> Run Quality Check</button>
</form>
