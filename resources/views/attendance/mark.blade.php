<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance — Mark & Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-0 fw-bold">Lecture Attendance — Mark & Edit</h5>
            <small class="text-muted">Select Class → Auto Sections → Lecture Timing → Mark Present / Absent</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.index', ['date' => $date, 'lecture_no' => $selectedLecture]) }}" class="btn btn-sm btn-outline-dark">Class Summary & Timing</a>
            <a href="{{ route('attendance.student') }}" class="btn btn-sm btn-outline-primary">Student View</a>
            <button type="button" onclick="if(window.history.length>1){window.history.back();}else{window.location='{{ (auth()->check() && strtolower((string) auth()->user()->role) === 'teacher') ? route('teacher.classes.index') : ((auth()->check() && strtolower((string) auth()->user()->role) === 'admin') ? route('dashboard') : route('student.profile')) }}';}" class="btn btn-sm btn-outline-secondary">← Back</button>
            <a href="{{ (auth()->check() && strtolower((string) auth()->user()->role) === 'teacher') ? route('teacher.classes.index') : ((auth()->check() && strtolower((string) auth()->user()->role) === 'admin') ? route('dashboard') : route('student.profile')) }}" class="btn btn-sm btn-secondary">Dashboard</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2 small">{{ session('success') }}</div>
    @endif

    @if($holidayForDate)
        <div class="alert alert-warning py-2 small">
            <strong>School Holiday ({{ $date }}):</strong> {{ $holidayForDate->title }}
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('attendance.mark') }}" id="filterForm" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small mb-1">Date</label>
                    <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Class</label>
                    <select name="student_class" id="classSelect" class="form-select form-select-sm" required>
                        <option value="">Select Class</option>
                        @foreach($classesList as $cls)
                            <option value="{{ $cls }}" {{ $selectedClass === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Section</label>
                    <select name="section" id="sectionSelect" class="form-select form-select-sm">
                        <option value="">All Sections</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Lecture & Timing</label>
                    <select name="lecture_no" class="form-select form-select-sm" required>
                        @foreach($lectures as $lec)
                            <option value="{{ $lec->lecture_no }}" {{ (int) $selectedLecture === (int) $lec->lecture_no ? 'selected' : '' }}>
                                {{ $lec->title }} ({{ $lec->time_range }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Load</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
            <div class="small">
                <strong>{{ $selectedClass ?: '-' }}</strong>
                @if($selectedSection !== '') / <strong>{{ $selectedSection }}</strong> @endif
                | <strong>{{ $activeLecture ? $activeLecture->title . ' (' . $activeLecture->time_range . ')' : 'Lecture ' . $selectedLecture }}</strong>
                | Students: <strong>{{ $students->count() }}</strong>
            </div>
            @if($students->isNotEmpty())
                <div class="d-flex gap-2">
                    <button type="button" onclick="markAll('present')" class="btn btn-xs btn-sm btn-outline-success py-1">All Present</button>
                    <button type="button" onclick="markAll('absent')" class="btn btn-xs btn-sm btn-outline-danger py-1">All Absent</button>
                </div>
            @endif
        </div>

        @if($students->isEmpty())
            <div class="card-body text-center text-muted small py-4">No students found for selected class/section.</div>
        @else
            <form method="POST" action="{{ route('attendance.save') }}">
                @csrf
                <input type="hidden" name="attendance_date" value="{{ $date }}">
                <input type="hidden" name="student_class" value="{{ $selectedClass }}">
                <input type="hidden" name="section" value="{{ $selectedSection }}">
                <input type="hidden" name="lecture_no" value="{{ $selectedLecture }}">

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Roll No</th>
                                <th>Student</th>
                                <th>Attendance</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $i => $st)
                                @php
                                    $rec = $records->get($st->id);
                                    $status = old("statuses.{$st->id}", $rec->status ?? 'present');
                                    $note = old("remarks.{$st->id}", $rec->remarks ?? '');
                                @endphp
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $st->roll_no ?: '-' }}</td>
                                    <td class="fw-medium">{{ $st->name }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <input type="radio" class="btn-check att-radio" name="statuses[{{ $st->id }}]" id="p_{{ $st->id }}" value="present" {{ $status === 'present' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-success" for="p_{{ $st->id }}">Present</label>

                                            <input type="radio" class="btn-check att-radio" name="statuses[{{ $st->id }}]" id="a_{{ $st->id }}" value="absent" {{ $status === 'absent' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-danger" for="a_{{ $st->id }}">Absent</label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="remarks[{{ $st->id }}]" value="{{ $note }}" placeholder="Optional" class="form-control form-control-sm">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white text-end py-2">
                    <button type="submit" class="btn btn-sm btn-primary px-4">Save / Update Attendance</button>
                </div>
            </form>
        @endif
    </div>
</div>

<script>
const sectionsMap = @json($sectionsByClass);
const initialSection = @json($selectedSection);
const classSelect = document.getElementById('classSelect');
const sectionSelect = document.getElementById('sectionSelect');

function populateSections(selectedSec) {
    const cls = classSelect.value;
    const list = sectionsMap[cls] || [];
    sectionSelect.innerHTML = '<option value="">All Sections</option>';
    list.forEach(function (sec) {
        const opt = document.createElement('option');
        opt.value = sec;
        opt.textContent = sec;
        if (sec === selectedSec) opt.selected = true;
        sectionSelect.appendChild(opt);
    });
}

classSelect.addEventListener('change', function () {
    populateSections('');
    document.getElementById('filterForm').submit();
});

function markAll(val) {
    document.querySelectorAll('.att-radio[value="' + val + '"]').forEach(function (el) {
        el.checked = true;
    });
}

populateSections(initialSection);
</script>
</body>
</html>