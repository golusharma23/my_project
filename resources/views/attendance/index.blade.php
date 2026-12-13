<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Summary & Lecture Timing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-0 fw-bold">Class-wise Present & Absent Summary</h5>
            <small class="text-muted">Lecture-wise counts, admin lecture timings & school holidays</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.mark', ['date' => $date, 'lecture_no' => $selectedLecture]) }}" class="btn btn-sm btn-primary">Mark / Edit Attendance</a>
            <a href="{{ route('attendance.student') }}" class="btn btn-sm btn-outline-primary">Student View</a>
            <button type="button" onclick="if(window.history.length>1){window.history.back();}else{window.location='{{ route('dashboard') }}';}" class="btn btn-sm btn-outline-secondary">← Back</button>
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary">Dashboard</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2 small">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2 small">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Present</div>
                <div class="fs-5 fw-bold text-success">{{ $totalPresent }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Absent</div>
                <div class="fs-5 fw-bold text-danger">{{ $totalAbsent }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Recorded Entries</div>
                <div class="fs-5 fw-bold">{{ $totalPresent + $totalAbsent }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Attendance %</div>
                <div class="fs-5 fw-bold text-primary">{{ $overallRate }}</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small mb-1">Date</label>
                    <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Class</label>
                    <select name="student_class" class="form-select form-select-sm">
                        <option value="">All Classes</option>
                        @foreach($classesList as $cls)
                            <option value="{{ $cls }}" {{ $selectedClass === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small mb-1">Lecture</label>
                    <select name="lecture_no" class="form-select form-select-sm">
                        @foreach($lectures as $lec)
                            <option value="{{ $lec->lecture_no }}" {{ (int) $selectedLecture === (int) $lec->lecture_no ? 'selected' : '' }}>
                                {{ $lec->title }} ({{ $lec->time_range }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-dark w-100">Apply Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-2 fw-semibold small">Class-wise Breakdown</div>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Class / Section</th>
                        <th>Students</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Attendance %</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classSummary as $row)
                        <tr>
                            <td class="fw-medium">{{ $row['class_label'] }}</td>
                            <td>{{ $row['total_students'] }}</td>
                            <td class="text-success fw-semibold">{{ $row['present'] }}</td>
                            <td class="text-danger fw-semibold">{{ $row['absent'] }}</td>
                            <td class="fw-semibold">{{ $row['rate'] }}</td>
                            <td class="text-end">
                                <a href="{{ route('attendance.mark', ['date' => $date, 'student_class' => $row['student_class'], 'section' => $row['section'], 'lecture_no' => $selectedLecture]) }}" class="btn btn-sm btn-outline-primary py-0">Mark / Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted small py-3">No classes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($isAdmin ?? false)
    <div class="row g-3">
        {{-- Admin: Lecture Timings --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-2 fw-semibold small">Admin: Daily Lecture Timings (Click lecture to edit)</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('attendance.schedule.save') }}" class="row g-2 align-items-end mb-3">
                        @csrf
                        <div class="col-6 col-sm-2">
                            <label class="form-label small mb-1">Lec #</label>
                            <input type="number" id="lecNoInput" name="lecture_no" min="1" max="15" value="1" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-sm-4">
                            <label class="form-label small mb-1">Title</label>
                            <input type="text" id="lecTitleInput" name="title" value="Lecture 1" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small mb-1">Start</label>
                            <input type="time" id="lecStartInput" name="start_time" value="08:00" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small mb-1">End</label>
                            <input type="time" id="lecEndInput" name="end_time" value="08:45" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12 col-sm-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100 text-nowrap">Save</button>
                        </div>
                    </form>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($lectures as $lec)
                            <div class="d-inline-flex align-items-center border rounded bg-light px-2 py-1 small gap-1">
                                <button type="button"
                                        class="btn btn-link p-0 text-decoration-none text-dark small fw-medium"
                                        onclick="loadLectureForEdit({{ $lec->lecture_no }}, @js($lec->title), '{{ substr((string)$lec->start_time, 0, 5) }}', '{{ substr((string)$lec->end_time, 0, 5) }}')">
                                    {{ $lec->title }}: {{ $lec->time_range }}
                                </button>
                                <form method="POST" action="{{ route('attendance.schedule.delete', $lec->id) }}" class="d-inline ms-1" onsubmit="return confirm('Remove this lecture timing?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-close" style="width: 0.55rem; height: 0.55rem;" title="Delete"></button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Admin: Pure School Holidays --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-2 fw-semibold small">Admin: School Holidays (Whole School)</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('attendance.holiday') }}" class="row g-2 align-items-end mb-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Date</label>
                            <input type="date" name="holiday_date" value="{{ $date }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small mb-1">Holiday Title</label>
                            <input type="text" name="title" placeholder="Holiday title" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1">Type</label>
                            <select name="type" class="form-select form-select-sm">
                                <option value="holiday">Holiday</option>
                                <option value="sunday_off">Sunday Off</option>
                                <option value="event">Event</option>
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-sm btn-success">Add School Holiday</button>
                        </div>
                    </form>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($holidays as $h)
                            <div class="d-inline-flex align-items-center border rounded bg-warning-subtle text-dark px-2 py-1 small gap-2">
                                <span>{{ $h->holiday_date->format('Y-m-d') }} — {{ $h->title }}</span>
                                <form method="POST" action="{{ route('attendance.holiday.delete', $h->id) }}" class="d-inline" onsubmit="return confirm('Delete this holiday?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-close" style="width: 0.55rem; height: 0.55rem;" title="Delete"></button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function loadLectureForEdit(no, title, startTime, endTime) {
    document.getElementById('lecNoInput').value = no;
    document.getElementById('lecTitleInput').value = title;
    document.getElementById('lecStartInput').value = startTime;
    document.getElementById('lecEndInput').value = endTime;
}
</script>
</body>
</html>