<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Real Attendance Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-0 fw-bold">Student Attendance Record</h5>
            <small class="text-muted">Actual recorded Present / Absent lectures & school holidays</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.mark') }}" class="btn btn-sm btn-outline-primary">Mark / Edit</a>
            <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-outline-dark">Class Summary</a>
            <button type="button" onclick="if(window.history.length>1){window.history.back();}else{window.location='{{ route('dashboard') }}';}" class="btn btn-sm btn-outline-secondary">← Back</button>
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary">Dashboard</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('attendance.student') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small mb-1">Student</label>
                    <select name="student_id" class="form-select form-select-sm">
                        @foreach($studentsList as $st)
                            <option value="{{ $st->id }}" {{ ($student && $student->id === $st->id) ? 'selected' : '' }}>
                                {{ $st->name }} ({{ $st->student_class ?: '-' }} {{ $st->section ? '- ' . $st->section : '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small mb-1">Month</label>
                    <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">View</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Present</div>
                <div class="fs-5 fw-bold text-success">{{ $presentCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Absent</div>
                <div class="fs-5 fw-bold text-danger">{{ $absentCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">School Holidays</div>
                <div class="fs-5 fw-bold text-warning">{{ $holidayCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Attendance %</div>
                <div class="fs-5 fw-bold text-primary">{{ $realPercentage }}</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-2 fw-semibold small">
            Recorded Lecture Entries ({{ $month }})
            @if($student) — {{ $student->name }} @endif
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Lecture & Timing</th>
                        <th>Status</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $r)
                        <tr>
                            <td>{{ $r->attendance_date->format('Y-m-d') }}</td>
                            <td>{{ $r->lecture_slot ?: ('Lecture ' . $r->lecture_no) }}</td>
                            <td>
                                @if($r->status === 'present')
                                    <span class="badge bg-success">Present</span>
                                @else
                                    <span class="badge bg-danger">Absent</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $r->remarks ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted small py-4">No attendance marked yet for this month.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>