{{-- Export Tab --}}
<h6 class="fw-bold mb-4"><i class="bi bi-box-seam me-2" style="color: var(--mt-accent);"></i>Export Package</h6>

@php $canExport = $project->latestQualityCheck?->passed && $project->selectedMusic && $project->selectedThumbnail && $project->selectedMetadata; @endphp

@if(!$canExport)
    <div class="p-3 rounded-3 mb-4" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.2);">
        <small style="color: #fbbf24;"><i class="bi bi-info-circle me-1"></i>Exporting does not guarantee YouTube monetization. Always review your content before publishing.</small>
    </div>
    <p style="color: rgba(255,255,255,0.5);">Complete the following before exporting:</p>
    <ul style="color: rgba(255,255,255,0.5);">
        @if(!$project->selectedMusic) <li>Select a music track</li> @endif
        @if(!$project->selectedThumbnail) <li>Select a thumbnail</li> @endif
        @if(!$project->selectedMetadata) <li>Select metadata</li> @endif
        @if(!$project->latestQualityCheck?->passed) <li>Pass the quality gate</li> @endif
    </ul>
@else
    <form action="{{ route('projects.exports.store', $project) }}" method="POST" class="mb-4">
        @csrf
        <button type="submit" class="btn btn-mt-primary"><i class="bi bi-box-seam me-1"></i> Create Export Package</button>
    </form>
@endif

@if($project->exports->isNotEmpty())
    <h6 class="fw-bold mb-3">Export History</h6>
    <div class="table-responsive">
        <table class="table mt-table mb-0">
            <thead><tr><th>Date</th><th>Status</th><th>Size</th><th></th></tr></thead>
            <tbody>
                @foreach($project->exports as $export)
                <tr>
                    <td>{{ $export->created_at->format('Y-m-d H:i') }}</td>
                    <td><span class="badge bg-{{ $export->status === 'completed' ? 'success' : ($export->status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($export->status) }}</span></td>
                    <td>{{ $export->zip_size ? number_format($export->zip_size / 1024, 1) . ' KB' : '—' }}</td>
                    <td>
                        @if($export->status === 'completed')
                            <a href="{{ route('projects.exports.download', [$project, $export]) }}" class="btn btn-sm btn-mt-accent"><i class="bi bi-download me-1"></i>Download</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
