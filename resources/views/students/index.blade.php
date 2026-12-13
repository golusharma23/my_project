@extends('dashboard')

@section('title', 'Students Record — School Students Management')
@section('page_heading', 'Students Record')

@section('content')
<style>
    .students-page-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .students-page-title {
        font-size: 21px;
        font-weight: 700;
        color: #111827;
        margin: 0;
        letter-spacing: -0.015em;
    }

    .students-page-subtitle {
        font-size: 12.5px;
        color: #6b7280;
        margin: 2px 0 0;
    }

    .students-summary-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
    }

    .summary-chip {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 999px;
        padding: 5px 13px;
        font-size: 12px;
        color: #374151;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }

    .summary-chip strong {
        color: #111827;
    }

    .students-filter-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }

    .students-table-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.06);
        overflow: hidden;
    }

    .student-avatar-img {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #d1d5db;
        flex-shrink: 0;
    }

    .student-avatar-fallback {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #eef2ff;
        color: #1d4ed8;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #c7d2fe;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .student-name-link {
        color: #111827;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .student-name-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .student-meta-sub {
        font-size: 11.5px;
        color: #6b7280;
    }

    .class-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
        background: #f3f4f6;
        color: #1f2937;
        border: 1px solid #e5e7eb;
    }

    .action-btn-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .sortable-col {
        cursor: pointer;
        user-select: none;
    }

    .sortable-col:hover {
        color: #1d4ed8;
    }

    .empty-state-box {
        padding: 44px 20px;
        text-align: center;
        color: #6b7280;
    }

    @media (max-width: 767.98px) {
        .action-btn-group {
            flex-wrap: wrap;
        }
    }
</style>

@php
    $totalCount = $students->count();
    $distinctStreams = $students->pluck('branch')->filter()->map(fn($b) => trim($b))->filter()->unique()->sort()->values();
    $distinctSections = $students->pluck('section')->filter()->map(fn($s) => trim($s))->filter()->unique()->sort()->values();
    $distinctClasses = $students->pluck('student_class')->filter()->map(fn($c) => trim($c))->filter()->unique()->sort()->values();
@endphp

<div class="students-page-header">
    <div>
        <h4 class="students-page-title">Students Record</h4>
        <p class="students-page-subtitle">Manage school (1st–12th) students by class, stream, section & admission year</p>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap no-print">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Print
        </button>
        <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>+ Add Student
        </a>
    </div>
</div>

<div class="students-summary-strip no-print">
    <div class="summary-chip">
        <i class="bi bi-people text-primary"></i>
        <span>Total Students: <strong id="totalStudentsCount">{{ $totalCount }}</strong></span>
    </div>
    <div class="summary-chip">
        <i class="bi bi-funnel text-info"></i>
        <span>Showing: <strong id="visibleStudentsCount">{{ $totalCount }}</strong></span>
    </div>
</div>

<div class="students-filter-card no-print">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="studentSearchInput" class="form-label small fw-semibold text-muted mb-1">
                Search Student
            </label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text"
                       id="studentSearchInput"
                       class="form-control"
                       placeholder="Name, roll no, class, stream, year..."
                       oninput="applyStudentFilters()">
            </div>
        </div>

        <div class="col-md-3">
            <label for="classFilterSelect" class="form-label small fw-semibold text-muted mb-1">
                Class (1st – 12th)
            </label>
            <select id="classFilterSelect" class="form-select form-select-sm" onchange="applyStudentFilters()">
                <option value="">All Classes</option>
                @foreach($distinctClasses as $cls)
                    <option value="{{ strtolower($cls) }}">{{ $cls }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label for="streamFilterSelect" class="form-label small fw-semibold text-muted mb-1">
                Stream (11th–12th)
            </label>
            <select id="streamFilterSelect" class="form-select form-select-sm" onchange="applyStudentFilters()">
                <option value="">All Streams</option>
                @foreach($distinctStreams as $st)
                    <option value="{{ strtolower($st) }}">{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label for="sectionFilterSelect" class="form-label small fw-semibold text-muted mb-1">
                Section
            </label>
            <div class="d-flex gap-1">
                <select id="sectionFilterSelect" class="form-select form-select-sm" onchange="applyStudentFilters()">
                    <option value="">All Sec</option>
                    @foreach($distinctSections as $sec)
                        <option value="{{ strtolower($sec) }}">Sec {{ $sec }}</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-outline-secondary btn-sm" title="Reset Filters" onclick="resetStudentFilters()">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card students-table-card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="studentsIndexTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 55px;" class="ps-3">#</th>
                        <th style="width: 68px;">Photo</th>
                        <th class="sortable-col" onclick="sortStudentsTable('name')" title="Sort by Name">
                            Student <i class="bi bi-arrow-down-up small text-muted ms-1"></i>
                        </th>
                        <th class="sortable-col" onclick="sortStudentsTable('class')" title="Sort by Class">
                            Class & Stream <i class="bi bi-arrow-down-up small text-muted ms-1"></i>
                        </th>
                        <th>Section & Year</th>
                        <th style="width: 245px;" class="text-end pe-3 no-print">Actions</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody">
                    @forelse($students as $index => $student)
                        @php
                            $className = trim((string) ($student->student_class ?? ''));
                            $initials = collect(explode(' ', trim($student->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr class="student-row"
                            data-name="{{ strtolower($student->name) }}"
                            data-class="{{ strtolower($className) }}"
                            data-stream="{{ strtolower(trim((string) $student->branch)) }}"
                            data-section="{{ strtolower(trim((string) $student->section)) }}"
                            data-search="{{ strtolower(($student->name ?? '') . ' ' . ($student->email ?? '') . ' ' . ($student->roll_no ?? '') . ' ' . $className . ' ' . ($student->branch ?? '') . ' ' . ($student->section ?? '') . ' ' . ($student->admission_year ?? '')) }}">
                            <td class="ps-3 text-muted row-index">{{ $index + 1 }}</td>
                            <td>
                                @if($student->profile_image)
                                    <img src="{{ asset('storage/' . $student->profile_image) }}"
                                         alt="{{ $student->name }}"
                                         class="student-avatar-img">
                                @else
                                    <span class="student-avatar-fallback">{{ $initials ?: 'ST' }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('students.show', $student->id) }}" class="student-name-link">
                                    {{ $student->name }}
                                </a>
                                <div class="student-meta-sub">
                                    @if($student->roll_no)
                                        <span>Roll: {{ $student->roll_no }}</span>
                                    @endif
                                    @if($student->roll_no && $student->email)
                                        <span class="mx-1">•</span>
                                    @endif
                                    <span>{{ $student->email }}</span>
                                </div>
                            </td>
                            <td>
                                @if($className)
                                    <span class="class-pill">{{ $className }}</span>
                                @endif
                                @if($student->branch)
                                    <span class="badge bg-primary-subtle text-primary border fw-normal ms-1">
                                        {{ $student->branch }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">
                                    {{ $student->section ? 'Section ' . $student->section : 'No Section' }}
                                </div>
                                <div class="student-meta-sub">
                                    Adm: {{ $student->admission_year ?? '-' }}
                                    @if($student->previous_admission_year)
                                        <span>(Prev: {{ $student->previous_admission_year }})</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end pe-3 no-print">
                                <div class="action-btn-group justify-content-end">
                                    <button type="button"
                                            class="btn btn-outline-secondary btn-sm"
                                            title="Quick Preview"
                                            data-name="{{ e($student->name) }}"
                                            data-roll-no="{{ e($student->roll_no ?? '-') }}"
                                            data-email="{{ e($student->email ?? '-') }}"
                                            data-phone="{{ e($student->phone ?? '-') }}"
                                            data-guardian="{{ e(($student->guardian_name ?? '-') . ($student->guardian_phone ? ' (' . $student->guardian_phone . ')' : '')) }}"
                                            data-class="{{ e($className ?: '-') }}"
                                            data-stream="{{ e($student->branch ?? '-') }}"
                                            data-section="{{ e($student->section ? 'Section ' . $student->section : '-') }}"
                                            data-adm-year="{{ e($student->admission_year ?? '-') }}"
                                            data-prev-adm="{{ e(($student->previous_admission_year ?? '-') . ($student->previous_details ? ' — ' . $student->previous_details : '')) }}"
                                            data-address="{{ e($student->address ?? '-') }}"
                                            data-photo="{{ $student->profile_image ? e(asset('storage/' . $student->profile_image)) : '' }}"
                                            data-profile-url="{{ e(route('students.show', $student->id)) }}"
                                            onclick="openQuickPreview(this)">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <a href="{{ route('students.show', $student->id) }}"
                                       class="btn btn-info btn-sm text-white">
                                        Profile
                                    </a>

                                    <a href="{{ route('students.edit', $student->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('students.destroy', $student->id) }}"
                                          method="POST"
                                          class="d-inline m-0"
                                          onsubmit="return confirm('Delete this student?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyDbRow">
                            <td colspan="6">
                                <div class="empty-state-box">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                    <div class="fw-semibold text-dark mb-1">No student records found.</div>
                                    <div class="small mb-3">Start by adding a school student record.</div>
                                    <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
                                        + Add First Student
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="noFilterMatchRow" style="display: none;">
                        <td colspan="6">
                            <div class="empty-state-box">
                                <i class="bi bi-search fs-3 d-block mb-2 text-secondary"></i>
                                <div class="fw-semibold text-dark mb-1">No matching students found</div>
                                <div class="small mb-2">Try changing your search keyword or clearing active filters.</div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="resetStudentFilters()">
                                    Clear Filters
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="studentQuickPreviewModal" tabindex="-1" aria-labelledby="studentQuickPreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="studentQuickPreviewLabel">Student Quick Preview</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <img id="previewPhotoImg"
                         src=""
                         alt="Student Photo"
                         class="rounded-circle border object-fit-cover"
                         style="width: 64px; height: 64px; display: none;">
                    <div id="previewPhotoFallback"
                         class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-muted small"
                         style="width: 64px; height: 64px;">
                        No Photo
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0 fw-bold" id="previewName">-</h5>
                            <span class="badge bg-primary-subtle text-primary border">School</span>
                        </div>
                        <div class="text-muted small" id="previewEmail">-</div>
                    </div>
                </div>

                <div class="row g-2 small">
                    <div class="col-6">
                        <div class="text-muted">Roll No</div>
                        <div class="fw-semibold" id="previewRoll">-</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Student Phone</div>
                        <div class="fw-semibold" id="previewPhone">-</div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted">Class</div>
                        <div class="fw-semibold" id="previewClass">-</div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted">Stream</div>
                        <div class="fw-semibold" id="previewStream">-</div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted">Section</div>
                        <div class="fw-semibold" id="previewSection">-</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted">Admission Year</div>
                        <div class="fw-semibold" id="previewAdmYear">-</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted">Guardian</div>
                        <div class="fw-semibold" id="previewGuardian">-</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted">Previous Year Admission</div>
                        <div class="fw-semibold" id="previewPrevAdm">-</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted">Address</div>
                        <div class="fw-semibold" id="previewAddress">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <a href="#" id="previewFullProfileBtn" class="btn btn-primary btn-sm">Open Full Profile</a>
            </div>
        </div>
    </div>
</div>

<script>
    let currentSortKey = null;
    let currentSortAsc = true;

    function applyStudentFilters() {
        const searchVal = (document.getElementById('studentSearchInput')?.value || '').trim().toLowerCase();
        const classVal = (document.getElementById('classFilterSelect')?.value || '').trim().toLowerCase();
        const streamVal = (document.getElementById('streamFilterSelect')?.value || '').trim().toLowerCase();
        const secVal = (document.getElementById('sectionFilterSelect')?.value || '').trim().toLowerCase();

        const rows = Array.from(document.querySelectorAll('#studentsTableBody .student-row'));
        const noMatchRow = document.getElementById('noFilterMatchRow');
        const visibleCounter = document.getElementById('visibleStudentsCount');

        let visibleCount = 0;

        rows.forEach(function (row) {
            const haystack = row.getAttribute('data-search') || '';
            const rowClass = row.getAttribute('data-class') || '';
            const rowStream = row.getAttribute('data-stream') || '';
            const rowSec = row.getAttribute('data-section') || '';

            const matchesSearch = !searchVal || haystack.includes(searchVal);
            const matchesClass = !classVal || rowClass === classVal;
            const matchesStream = !streamVal || rowStream === streamVal;
            const matchesSec = !secVal || rowSec === secVal;

            const show = matchesSearch && matchesClass && matchesStream && matchesSec;
            row.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
                const indexCell = row.querySelector('.row-index');
                if (indexCell) indexCell.textContent = visibleCount;
            }
        });

        if (visibleCounter) visibleCounter.textContent = visibleCount;
        if (noMatchRow) noMatchRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
    }

    function resetStudentFilters() {
        ['studentSearchInput', 'classFilterSelect', 'streamFilterSelect', 'sectionFilterSelect'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        applyStudentFilters();
    }

    function sortStudentsTable(sortKey) {
        const tbody = document.getElementById('studentsTableBody');
        const rows = Array.from(tbody.querySelectorAll('.student-row'));
        if (rows.length < 2) return;

        if (currentSortKey === sortKey) {
            currentSortAsc = !currentSortAsc;
        } else {
            currentSortKey = sortKey;
            currentSortAsc = true;
        }

        rows.sort(function (a, b) {
            const valA = (a.getAttribute('data-' + sortKey) || '').toLowerCase();
            const valB = (b.getAttribute('data-' + sortKey) || '').toLowerCase();
            if (valA < valB) return currentSortAsc ? -1 : 1;
            if (valA > valB) return currentSortAsc ? 1 : -1;
            return 0;
        });

        const noMatchRow = document.getElementById('noFilterMatchRow');
        rows.forEach(row => tbody.insertBefore(row, noMatchRow));
        applyStudentFilters();
    }

    function openQuickPreview(btn) {
        if (!btn) return;

        document.getElementById('previewName').textContent = btn.getAttribute('data-name') || '-';
        document.getElementById('previewEmail').textContent = btn.getAttribute('data-email') || '-';
        document.getElementById('previewRoll').textContent = btn.getAttribute('data-roll-no') || '-';
        document.getElementById('previewPhone').textContent = btn.getAttribute('data-phone') || '-';
        document.getElementById('previewClass').textContent = btn.getAttribute('data-class') || '-';
        document.getElementById('previewStream').textContent = btn.getAttribute('data-stream') || '-';
        document.getElementById('previewSection').textContent = btn.getAttribute('data-section') || '-';
        document.getElementById('previewAdmYear').textContent = btn.getAttribute('data-adm-year') || '-';
        document.getElementById('previewGuardian').textContent = btn.getAttribute('data-guardian') || '-';
        document.getElementById('previewPrevAdm').textContent = btn.getAttribute('data-prev-adm') || '-';
        document.getElementById('previewAddress').textContent = btn.getAttribute('data-address') || '-';
        document.getElementById('previewFullProfileBtn').setAttribute('href', btn.getAttribute('data-profile-url') || '#');

        const photoUrl = btn.getAttribute('data-photo') || '';
        const photoImg = document.getElementById('previewPhotoImg');
        const photoFallback = document.getElementById('previewPhotoFallback');

        if (photoUrl) {
            photoImg.src = photoUrl;
            photoImg.style.display = 'block';
            photoFallback.style.display = 'none';
        } else {
            photoImg.style.display = 'none';
            photoFallback.style.display = 'flex';
        }

        const modalEl = document.getElementById('studentQuickPreviewModal');
        if (modalEl && window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    }
</script>
@endsection
