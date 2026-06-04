{{-- License Ledger Tab --}}
<h6 class="fw-bold mb-4"><i class="bi bi-file-lock me-2" style="color: var(--mt-primary);"></i>License Ledger</h6>

@if($project->licenseLedgers->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-file-lock" style="font-size: 3rem; color: rgba(124, 58, 237, 0.3);"></i>
        <p class="mt-3" style="color: rgba(255,255,255,0.4);">No generation records yet.</p>
    </div>
@else
    <div class="table-responsive">
        <table class="table mt-table mb-0">
            <thead><tr><th>Asset Type</th><th>Provider</th><th>Model</th><th>Generated At</th><th>Commercial Use</th><th>Hash</th></tr></thead>
            <tbody>
                @foreach($project->licenseLedgers as $ledger)
                <tr>
                    <td><span class="badge-mt" style="background: rgba(124, 58, 237, 0.12); color: #a78bfa;">{{ ucfirst($ledger->asset_type) }}</span></td>
                    <td>{{ $ledger->provider ?? '—' }}</td>
                    <td>{{ $ledger->model ?? '—' }}</td>
                    <td style="font-size: 0.85rem;">{{ $ledger->generated_at?->format('Y-m-d H:i') ?? '—' }}</td>
                    <td>
                        @if($ledger->commercial_use_allowed)
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-danger">No</span>
                        @endif
                    </td>
                    <td><code style="font-size: 0.7rem;">{{ $ledger->asset_hash ? substr($ledger->asset_hash, 0, 12) . '...' : '—' }}</code></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
