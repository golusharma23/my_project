<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Class Schedule — Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('student.class.schedule') }}">
            <i class="bi bi-calendar3-event me-2"></i>My Class Schedule
        </a>
        <div class="d-flex align-items-center gap-2">
            @if(Route::has('student.profile'))
                <a href="{{ route('student.profile') }}" class="btn btn-outline-light btn-sm">My Profile</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-warning btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0 fw-bold">Live Class Schedule</h4>
            <small class="text-muted">Read-only schedule matching your registered class and section</small>
        </div>
    </div>

    @if(!$student)
        <div class="alert alert-warning border-0 shadow-sm">
            Aapki student profile abhi complete nahi mili hai. Kripya pehle apni class/section profile details update karein.
        </div>
    @else
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-2 px-3 d-flex flex-wrap gap-3 align-items-center small">
                <span><strong>Student:</strong> {{ $student->name ?? auth()->user()->name }}</span>
                <span><strong>Class:</strong> {{ $student->student_class ?? '-' }}</span>
                @if(!empty($student->branch))
                    <span><strong>Stream:</strong> {{ $student->branch }}</span>
                @endif
                <span><strong>Section:</strong> {{ $student->section ?? 'All / Not Set' }}</span>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-semibold">Scheduled & Live Classes</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Date</th>
                            <th>Time Slot</th>
                            <th>Subject</th>
                            <th>Teacher</th>
                            <th>Status</th>
                            <th class="pe-3">Notes / Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $i => $item)
                            <tr>
                                <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                                <td>{{ $item->class_date ? $item->class_date->format('d M Y') : '-' }}</td>
                                <td class="fw-medium">{{ $item->time_slot }}</td>
                                <td class="fw-semibold">{{ $item->subject }}</td>
                                <td>
                                    <div>{{ $item->teacher->name ?? 'Assigned Teacher' }}</div>
                                    @if($item->handoverFrom && $item->handoverFrom->teacher)
                                        <small class="text-info">Proxy for {{ $item->handoverFrom->teacher->name }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status === 'completed')
                                        <span class="badge bg-success-subtle text-success border">Completed</span>
                                    @elseif($item->status === 'handed_over')
                                        <span class="badge bg-warning-subtle text-warning border">Handed Over</span>
                                        @if($item->handedOverTo)
                                            <div class="small text-muted mt-1">Covered by {{ $item->handedOverTo->name }}</div>
                                        @endif
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border">Scheduled</span>
                                    @endif
                                </td>
                                <td class="pe-3 small text-muted">{{ $item->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Aapki class/section ke liye abhi koi class scheduled nahi hai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
