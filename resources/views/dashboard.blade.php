@extends('layouts.app')

@section('title', 'Dashboard — MoodTrack Studio')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-grid-1x2-fill me-2" style="color: var(--mt-primary);"></i>Dashboard</h1>
    <p>Create original music release packages for YouTube.</p>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3 animate-fade-in animate-delay-1">
        <div class="mt-card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(124, 58, 237, 0.15); color: var(--mt-primary);">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <span class="badge-mt" style="background: rgba(124, 58, 237, 0.15); color: #a78bfa;">Projects</span>
                </div>
                <div class="stat-value">{{ $totalProjects }}</div>
                <div class="stat-label mt-1">Total Projects</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3 animate-fade-in animate-delay-2">
        <div class="mt-card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(6, 182, 212, 0.15); color: var(--mt-accent);">
                        <i class="bi bi-music-note-beamed"></i>
                    </div>
                    <span class="badge-mt" style="background: rgba(6, 182, 212, 0.15); color: #67e8f9;">Music</span>
                </div>
                <div class="stat-value">{{ $totalMusic }}</div>
                <div class="stat-label mt-1">Music Generated</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3 animate-fade-in animate-delay-3">
        <div class="mt-card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <span class="badge-mt" style="background: rgba(16, 185, 129, 0.15); color: #6ee7b7;">Ready</span>
                </div>
                <div class="stat-value">{{ $readyToExport }}</div>
                <div class="stat-label mt-1">Ready to Export</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3 animate-fade-in animate-delay-4">
        <div class="mt-card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <span class="badge-mt" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24;">Quality</span>
                </div>
                <div class="stat-value">{{ $avgQuality ? number_format($avgQuality, 1) : '—' }}</div>
                <div class="stat-label mt-1">Avg Quality Score</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Projects -->
    <div class="col-lg-8 animate-fade-in animate-delay-2">
        <div class="mt-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2" style="color: var(--mt-primary);"></i>Recent Projects</h6>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-mt-glass">View All</a>
                </div>

                @if($recentProjects->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-music-note-list" style="font-size: 3rem; color: rgba(124, 58, 237, 0.3);"></i>
                        <p class="mt-3" style="color: rgba(255,255,255,0.4);">Start your first music project and generate a complete YouTube-ready release package.</p>
                        <a href="{{ route('projects.create') }}" class="btn btn-mt-primary mt-2">
                            <i class="bi bi-plus-lg me-1"></i> Create First Project
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table mt-table mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Genre</th>
                                    <th>Status</th>
                                    <th>Updated</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentProjects as $project)
                                <tr>
                                    <td class="fw-semibold">{{ $project->title }}</td>
                                    <td><span class="badge-mt" style="background: rgba(124, 58, 237, 0.12); color: #a78bfa;">{{ $project->genre }}</span></td>
                                    <td>
                                        <span class="badge bg-{{ $project->status_color }}">{{ $project->status_label }}</span>
                                    </td>
                                    <td style="color: rgba(255,255,255,0.4); font-size: 0.85rem;">{{ $project->updated_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-mt-glass">
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tips -->
    <div class="col-lg-4 animate-fade-in animate-delay-3">
        <div class="mt-card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-shield-check me-2" style="color: #10b981;"></i>Tips to Avoid AI Slop</h6>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex gap-2">
                        <i class="bi bi-check-circle-fill" style="color: #10b981; margin-top: 2px;"></i>
                        <small style="color: rgba(255,255,255,0.6);">Always listen to your track before exporting</small>
                    </div>
                    <div class="d-flex gap-2">
                        <i class="bi bi-check-circle-fill" style="color: #10b981; margin-top: 2px;"></i>
                        <small style="color: rgba(255,255,255,0.6);">Describe musical characteristics, not artist names</small>
                    </div>
                    <div class="d-flex gap-2">
                        <i class="bi bi-check-circle-fill" style="color: #10b981; margin-top: 2px;"></i>
                        <small style="color: rgba(255,255,255,0.6);">Avoid keyword stuffing in metadata</small>
                    </div>
                    <div class="d-flex gap-2">
                        <i class="bi bi-check-circle-fill" style="color: #10b981; margin-top: 2px;"></i>
                        <small style="color: rgba(255,255,255,0.6);">Don't use copyrighted characters in thumbnails</small>
                    </div>
                    <div class="d-flex gap-2">
                        <i class="bi bi-check-circle-fill" style="color: #10b981; margin-top: 2px;"></i>
                        <small style="color: rgba(255,255,255,0.6);">Review content before publishing to YouTube</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-card mt-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-line me-2" style="color: var(--mt-accent);"></i>Projects by Status</h6>
                @forelse($projectsByStatus as $status => $count)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small style="color: rgba(255,255,255,0.6);">{{ ucfirst(str_replace('_', ' ', $status)) }}</small>
                        <span class="badge bg-secondary">{{ $count }}</span>
                    </div>
                @empty
                    <small style="color: rgba(255,255,255,0.4);">No projects yet</small>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
