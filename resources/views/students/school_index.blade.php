@extends('dashboard')

@section('title', 'School Students — Students Management')
@section('page_heading', 'School Students (1st – 12th)')

@section('content')
@php
    $distinctClasses = $students->pluck('student_class')->filter()->map(fn($c) => trim($c))->filter()->unique()->sort()->values();
    $distinctSections = $students->pluck('section')->filter()->map(fn($s) => trim($s))->filter()->unique()->sort()->values();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h4 class="mb-0 fw-bold">School Students (1st – 12th)</h4>
            <span class="badge bg-success-subtle text-success border border-success-subtle">SCHOOL</span>
        </div>
        <small class="text-muted">Manage school students by class, section, admission year & parent details</small>
    </div>

    <div class="d-flex gap-2 flex-wrap no-print">
        <a href="{{ route('school.students.export.csv') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
        </a>
        <a href="{{ route('school.students.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add School Student
        </a>
    </div>
</div>

<!-- <form action="{{ route('school.students.promote') }}" method="POST" class="card border border-success-subtle bg-success-subtle bg-opacity-10 shadow-sm mb-3 no-print">
    @csrf
    <div class="card-body py-2">
        <div class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="from_class" class="form-control form-control-sm" placeholder="From Class (e.g. Class 7)" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="to_class" class="form-control form-control-sm" placeholder="To Class / Passout (e.g. Class 8)" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="section" class="form-control form-control-sm" placeholder="Section (optional)">
            </div>
            <div class="col-md-2">
                <input type="text" name="new_year" class="form-control form-control-sm" placeholder="New Year (opt)">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Promote matching school students?')">
                    <i class="bi bi-arrow-up-right-circle me-1"></i>Promote Class
                </button>
            </div>
        </div>
    </div>
</form> -->

<div class="card border-0 shadow-sm mb-3 no-print">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Search</label>
                <input type="text" id="schSearch" class="form-control form-control-sm" placeholder="Name, roll no, guardian, year..." oninput="filterSchoolTable()">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Class</label>
                <select id="schClass" class="form-select form-select-sm" onchange="filterSchoolTable()">
                    <option value="">All Classes</option>
                    @foreach($distinctClasses as $cls)
                        <option value="{{ strtolower($cls) }}">{{ $cls }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Section</label>
                <select id="schSection" class="form-select form-select-sm" onchange="filterSchoolTable()">
                    <option value="">All Sections</option>
                    @foreach($distinctSections as $sec)
                        <option value="{{ strtolower($sec) }}">Sec {{ $sec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetSchoolTable()">Reset</button>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="schoolStudentsTable">
            <thead class="table-success">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Student</th>
                    <th>Class & Section</th>
                    <th>Guardian</th>
                    <th>Admission Year</th>
                    <th class="text-end pe-3 no-print">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $index => $student)
                    <tr class="sch-row"
                        data-class="{{ strtolower(trim((string) $student->student_class)) }}"
                        data-section="{{ strtolower(trim((string) $student->section)) }}"
                        data-search="{{ strtolower(($student->name ?? '') . ' ' . ($student->email ?? '') . ' ' . ($student->roll_no ?? '') . ' ' . ($student->student_class ?? '') . ' ' . ($student->section ?? '') . ' ' . ($student->guardian_name ?? '') . ' ' . ($student->admission_year ?? '')) }}">
                        <td class="ps-3 text-muted sch-idx">{{ $index + 1 }}</td>
                        <td>
                            <a href="{{ route('students.show', $student->id) }}" class="fw-semibold text-dark text-decoration-none">
                                {{ $student->name }}
                            </a>
                            <div class="small text-muted">Roll: {{ $student->roll_no ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success border">{{ $student->student_class ?? '-' }}</span>
                            @if($student->section)
                                <span class="badge bg-light text-dark border ms-1">Sec {{ $student->section }}</span>
                            @endif
                            @if($student->branch)
                                <div class="small text-muted mt-1">Stream: {{ $student->branch }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="small fw-medium">{{ $student->guardian_name ?? '-' }}</div>
                            <div class="small text-muted">{{ $student->guardian_phone ?? '' }}</div>
                        </td>
                        <td>
                            <div class="small fw-medium">{{ $student->admission_year ?? '-' }}</div>
                            @if($student->previous_admission_year)
                                <div class="small text-muted">Prev: {{ $student->previous_admission_year }}</div>
                            @endif
                        </td>
                        <td class="text-end pe-3 no-print">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm text-white">Profile</a>
                                <a href="{{ route('school.students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this school student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No school students found. <a href="{{ route('school.students.create') }}">Add one now</a>.
                        </td>
                    </tr>
                @endforelse
                <tr id="schNoMatch" style="display:none;">
                    <td colspan="6" class="text-center text-muted py-4">No matching school students found.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    function filterSchoolTable() {
        const q = (document.getElementById('schSearch')?.value || '').trim().toLowerCase();
        const c = (document.getElementById('schClass')?.value || '').trim().toLowerCase();
        const s = (document.getElementById('schSection')?.value || '').trim().toLowerCase();

        const rows = Array.from(document.querySelectorAll('#schoolStudentsTable .sch-row'));
        let visible = 0;

        rows.forEach(row => {
            const match = (!q || (row.dataset.search || '').includes(q))
                && (!c || row.dataset.class === c)
                && (!s || row.dataset.section === s);
            row.style.display = match ? '' : 'none';
            if (match) {
                visible++;
                const idx = row.querySelector('.sch-idx');
                if (idx) idx.textContent = visible;
            }
        });

        const noMatch = document.getElementById('schNoMatch');
        if (noMatch) noMatch.style.display = (rows.length > 0 && visible === 0) ? '' : 'none';
    }

    function resetSchoolTable() {
        ['schSearch', 'schClass', 'schSection'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        filterSchoolTable();
    }
</script>
@endsection