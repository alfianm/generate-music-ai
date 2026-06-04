{{-- Overview Tab --}}
<div class="row g-4">
    <div class="col-md-8">
        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2" style="color: var(--mt-accent);"></i>Project Overview</h6>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3" style="background: var(--mt-surface-2);">
                    <small style="color: rgba(255,255,255,0.4);">Duration</small>
                    <div class="fw-bold mt-1">{{ $project->duration_seconds ? gmdate('i:s', $project->duration_seconds) : '—' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3" style="background: var(--mt-surface-2);">
                    <small style="color: rgba(255,255,255,0.4);">BPM</small>
                    <div class="fw-bold mt-1">{{ $project->bpm ?? '—' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3" style="background: var(--mt-surface-2);">
                    <small style="color: rgba(255,255,255,0.4);">Key</small>
                    <div class="fw-bold mt-1">{{ $project->musical_key ?? '—' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3" style="background: var(--mt-surface-2);">
                    <small style="color: rgba(255,255,255,0.4);">Use Case</small>
                    <div class="fw-bold mt-1">{{ ucfirst($project->use_case ?? '—') }}</div>
                </div>
            </div>
        </div>

        @if($project->instruments)
            <div class="mb-3">
                <small style="color: rgba(255,255,255,0.4);">Instruments</small>
                <div class="d-flex flex-wrap gap-2 mt-1">
                    @foreach($project->instruments as $instrument)
                        <span class="badge-mt" style="background: rgba(6, 182, 212, 0.12); color: #67e8f9;">{{ $instrument }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-check2-all me-2" style="color: #10b981;"></i>Production Status</h6>

        @php
            $steps = [
                ['label' => 'Creative Brief', 'done' => !empty($project->creative_brief)],
                ['label' => 'Music Selected', 'done' => $project->selectedMusic !== null],
                ['label' => 'Thumbnail Selected', 'done' => $project->selectedThumbnail !== null],
                ['label' => 'Metadata Selected', 'done' => $project->selectedMetadata !== null],
                ['label' => 'Quality Gate Passed', 'done' => $project->latestQualityCheck?->passed ?? false],
                ['label' => 'Exported', 'done' => $project->status === 'exported'],
            ];
        @endphp

        @foreach($steps as $step)
            <div class="d-flex align-items-center gap-2 mb-2">
                @if($step['done'])
                    <i class="bi bi-check-circle-fill" style="color: #10b981;"></i>
                @else
                    <i class="bi bi-circle" style="color: rgba(255,255,255,0.2);"></i>
                @endif
                <span style="color: {{ $step['done'] ? '#e2e0f0' : 'rgba(255,255,255,0.4)' }}; font-size: 0.875rem;">{{ $step['label'] }}</span>
            </div>
        @endforeach

        @if($project->latestQualityCheck)
            <div class="mt-3 p-3 rounded-3" style="background: var(--mt-surface-2);">
                <small style="color: rgba(255,255,255,0.4);">Quality Score</small>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <div class="fw-bold" style="font-size: 1.5rem; color: {{ $project->latestQualityCheck->overall_score >= 70 ? '#10b981' : '#f59e0b' }};">
                        {{ number_format($project->latestQualityCheck->overall_score, 1) }}
                    </div>
                    <small style="color: rgba(255,255,255,0.4);">/ 100</small>
                </div>
                <div class="mt-progress mt-2">
                    <div class="progress-bar" style="width: {{ $project->latestQualityCheck->overall_score }}%"></div>
                </div>
            </div>
        @endif
    </div>
</div>
