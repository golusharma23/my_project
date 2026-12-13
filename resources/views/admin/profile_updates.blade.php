@extends('dashboard')

@section('title', 'User Profile Updates — Students Management')
@section('page_heading', 'User Profile Updates')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0 fw-bold">User & Student Profile Activity</h4>
        <small class="text-muted">All profile edits, registrations, and self-service account updates</small>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Action</th>
                    <th>Details</th>
                    <th>IP</th>
                    <th class="pe-3">Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profileLogs as $index => $log)
                    <tr>
                        <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                        <td>
                            <span class="badge bg-info-subtle text-info border">{{ $log->action }}</span>
                        </td>
                        <td>{{ $log->description ?? '-' }}</td>
                        <td class="small text-muted">{{ $log->ip_address ?? '-' }}</td>
                        <td class="pe-3 small text-muted">
                            {{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No user or student profile updates recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($profileLogs, 'links'))
    <div class="mt-3">
        {{ $profileLogs->links() }}
    </div>
@endif
@endsection