@extends('dashboard')

@section('title', 'School Teacher Assignments')
@section('page_heading', 'School Teacher Class & Section Assignments')

@section('content')
@php
    $existingAssignmentsMeta = $assignments->map(function ($item) {
        return [
            'teacher_id' => (string) ($item->teacher_id ?? ''),
            'teacher_name' => $item->teacher->name ?? 'Teacher',
            'class_name' => (string) ($item->class_name ?? ''),
            'section' => strtoupper(trim((string) ($item->section ?? ''))),
            'branch' => strtolower(trim((string) ($item->branch ?? ''))),
            'class_date' => $item->class_date ? \Carbon\Carbon::parse($item->class_date)->format('Y-m-d') : '',
            'time_slot' => strtolower(preg_replace('/\s+/', ' ', trim((string) ($item->time_slot ?? '')))),
            'subject' => (string) ($item->subject ?? ''),
        ];
    })->values();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0 fw-bold">School Teacher Class Assignments</h4>
        <small class="text-muted">Assign school classes (1st–12th), sections, streams (for 11th–12th), and time slots to teachers</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="alert alert-warning d-none" id="assignmentConflictAlert" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-1"></i>
    <span id="assignmentConflictMessage"></span>
</div>

{{-- School Assign Form --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent fw-semibold">Assign School Class / Section</div>
    <div class="card-body">
        <form action="{{ route('admin.school.teacher.assignments.store') }}" method="POST" class="row g-3" id="schoolAssignmentForm">
            @csrf
            <input type="hidden" name="institution_type" value="school">

            <div class="col-md-4">
                <label class="form-label">Teacher <span class="text-danger">*</span></label>
                <select name="teacher_id" id="assignmentTeacherSelect" class="form-select" required>
                    <option value="">-- Select Teacher --</option>
                    @foreach($teachers as $teacher)
                        @php
                            $allowedClassesStr = is_array($teacher->assigned_classes ?? null)
                                ? implode(', ', $teacher->assigned_classes)
                                : ($teacher->assigned_classes ?? '');
                        @endphp
                        <option value="{{ $teacher->id }}"
                                data-allowed-classes="{{ $allowedClassesStr }}"
                                {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->name }} ({{ $teacher->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <select id="schoolClassInput" name="class_name" class="form-select" data-old-class="{{ old('class_name') }}" required>
                    <option value="">-- Select Class --</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Section</label>
                <input type="text" id="schoolSectionInput" name="section" value="{{ old('section') }}" class="form-control" placeholder="e.g. A">
            </div>

            <div class="col-md-3" id="schoolStreamWrapper">
                <label class="form-label" id="schoolStreamLabel">Stream <small class="text-muted">(11th–12th only)</small></label>
                <input type="text" id="schoolStreamInput" name="branch" value="{{ old('branch') }}" class="form-control" list="schoolStreamSuggestions" placeholder="e.g. PCM, PCB, Commerce">
                <datalist id="schoolStreamSuggestions">
                    <option value="PCM">
                    <option value="PCB">
                    <option value="Commerce">
                    <option value="Arts / Humanities">
                </datalist>
            </div>

            <div class="col-md-4">
                <label class="form-label">Subject <span class="text-danger">*</span></label>
                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="e.g. Mathematics, Science" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Class Date <span class="text-danger">*</span></label>
                <input type="date" id="schoolDateInput" name="class_date" value="{{ old('class_date', date('Y-m-d')) }}" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Time Slot <span class="text-danger">*</span></label>
                <input type="text" id="schoolSlotInput" name="time_slot" value="{{ old('time_slot') }}" class="form-control" placeholder="e.g. 09:00 AM - 09:45 AM" required>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" id="assignSubmitBtn">Assign Class</button>
            </div>

            <div class="col-12">
                <label class="form-label">Notes / Topic (Optional)</label>
                <input type="text" name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Chapter / topic or instruction for teacher">
            </div>
        </form>
    </div>
</div>

{{-- School Assignments Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent fw-semibold">Assigned School Classes & Live Status</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Teacher</th>
                    <th>Class & Section</th>
                    <th>Stream</th>
                    <th>Subject</th>
                    <th>Date & Slot</th>
                    <th>Status</th>
                    <th>Handover / Notes</th>
                    <th class="pe-3 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $index => $item)
                    <tr>
                        <td class="ps-3 text-muted">{{ method_exists($assignments, 'firstItem') ? $assignments->firstItem() + $index : $index + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->teacher->name ?? 'N/A' }}</div>
                            @if($item->handoverFrom && $item->handoverFrom->teacher)
                                <small class="text-info">Proxy for {{ $item->handoverFrom->teacher->name }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="fw-medium">{{ $item->class_name }}</span>
                            @if($item->section)
                                <span class="badge bg-light text-dark border ms-1">Sec {{ $item->section }}</span>
                            @endif
                        </td>
                        <td>{{ $item->branch ?? '-' }}</td>
                        <td>{{ $item->subject }}</td>
                        <td>
                            <div>{{ $item->class_date ? \Carbon\Carbon::parse($item->class_date)->format('d M Y') : '-' }}</div>
                            <small class="text-muted">{{ $item->time_slot }}</small>
                        </td>
                        <td>
                            @if($item->status === 'completed')
                                <span class="badge bg-success-subtle text-success border">Completed</span>
                            @elseif($item->status === 'handed_over')
                                <span class="badge bg-warning-subtle text-warning border">Handed Over</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border">Scheduled</span>
                            @endif
                        </td>
                        <td class="small">
                            @if($item->status === 'handed_over' && $item->handedOverTo)
                                <div class="fw-medium text-warning-emphasis">To: {{ $item->handedOverTo->name }}</div>
                            @endif
                            <div class="text-muted">{{ $item->notes ?? '-' }}</div>
                        </td>
                        <td class="pe-3 text-end">
                            <form action="{{ route('admin.teacher.assignments.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this school class assignment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            No school class assignments created yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($assignments, 'links'))
    <div class="mt-3">
        {{ $assignments->links() }}
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const teacherSelect = document.getElementById('assignmentTeacherSelect');
    const classSelect = document.getElementById('schoolClassInput');
    const sectionInput = document.getElementById('schoolSectionInput');
    const streamInput = document.getElementById('schoolStreamInput');
    const streamWrapper = document.getElementById('schoolStreamWrapper');
    const dateInput = document.getElementById('schoolDateInput');
    const slotInput = document.getElementById('schoolSlotInput');
    const formEl = document.getElementById('schoolAssignmentForm');
    const submitBtn = document.getElementById('assignSubmitBtn');
    const conflictAlert = document.getElementById('assignmentConflictAlert');
    const conflictMsg = document.getElementById('assignmentConflictMessage');

    if (!classSelect) return;

    const existingAssignments = @json($existingAssignmentsMeta);
    const allSchoolClasses = [
        'Class 1', 'Class 2', 'Class 3', 'Class 4',
        'Class 5', 'Class 6', 'Class 7', 'Class 8',
        'Class 9', 'Class 10', 'Class 11', 'Class 12'
    ];

    let initialOldClass = classSelect.getAttribute('data-old-class') || '';

    function normalizeClassLabel(val) {
        const raw = String(val || '').trim().toLowerCase();
        if (!raw) return '';
        const match = raw.match(/\b(1[0-2]|[1-9])(?:st|nd|rd|th)?\b/);
        if (match) return 'Class ' + parseInt(match[1], 10);
        return String(val || '').trim();
    }

    function normalizeSlot(val) {
        return String(val || '').trim().toLowerCase().replace(/\s+/g, ' ');
    }

    function getAllowedClassesForSelectedTeacher() {
        if (!teacherSelect || !teacherSelect.selectedOptions.length) {
            return allSchoolClasses;
        }

        const opt = teacherSelect.selectedOptions[0];
        const rawScope = (opt.getAttribute('data-allowed-classes') || '').trim().toLowerCase();

        if (!rawScope) {
            return allSchoolClasses;
        }

        // 1-8th range match (e.g. "class 1 to class 8", "1-8", "1st-8th", "1 to 8")
        const isOneToEight = /(?:^|\b)(?:class\s*)?1(?:st)?\s*(?:to|-|–)\s*(?:class\s*)?8(?:th)?(?:\b|$)/.test(rawScope);
        if (isOneToEight) {
            return allSchoolClasses.slice(0, 8);
        }

        const matchedClasses = [];
        allSchoolClasses.forEach((cls, idx) => {
            const num = idx + 1;
            const regex = new RegExp(`(?:\\bclass\\s*${num}\\b|\\b${num}(?:st|nd|rd|th)?\\b)`, 'i');
            if (regex.test(rawScope)) {
                matchedClasses.push(cls);
            }
        });

        return matchedClasses.length ? matchedClasses : allSchoolClasses;
    }

    function rebuildClassDropdown() {
        const allowedClasses = getAllowedClassesForSelectedTeacher();
        const desiredValue = initialOldClass || classSelect.value;
        initialOldClass = '';

        classSelect.innerHTML = '<option value="">-- Select Class --</option>';

        allowedClasses.forEach(cls => {
            const option = document.createElement('option');
            option.value = cls;
            option.textContent = cls;
            if (normalizeClassLabel(cls) === normalizeClassLabel(desiredValue)) {
                option.selected = true;
            }
            classSelect.appendChild(option);
        });

        if (!Array.from(classSelect.options).some(o => o.value === classSelect.value)) {
            classSelect.value = '';
        }
    }

    function syncStreamField() {
        const raw = (classSelect.value || '').trim().toLowerCase();
        const isSeniorSecondary = /(?:^|\b)(11|12|xi|xii)(?:st|nd|rd|th|\b)/i.test(raw);

        if (!streamInput) return;

        if (isSeniorSecondary) {
            streamInput.disabled = false;
            if (streamWrapper) streamWrapper.style.opacity = '1';
        } else {
            streamInput.value = '';
            streamInput.disabled = true;
            if (streamWrapper) streamWrapper.style.opacity = '0.55';
        }
    }

    function checkScheduleConflict() {
        const teacherId = teacherSelect ? String(teacherSelect.value || '') : '';
        const normClass = normalizeClassLabel(classSelect.value);
        const normSection = String(sectionInput ? sectionInput.value : '').trim().toUpperCase();
        const normBranch = String(streamInput ? streamInput.value : '').trim().toLowerCase();
        const classDate = String(dateInput ? dateInput.value : '').trim();
        const normSlot = normalizeSlot(slotInput ? slotInput.value : '');

        let message = '';

        if (classDate && normSlot) {
            if (teacherId) {
                const tConflict = existingAssignments.find(a =>
                    a.teacher_id === teacherId &&
                    a.class_date === classDate &&
                    normalizeSlot(a.time_slot) === normSlot
                );
                if (tConflict) {
                    message = `${tConflict.teacher_name} already has a class (${normalizeClassLabel(tConflict.class_name)}${tConflict.section ? ' - Sec ' + tConflict.section : ''}) scheduled in the "${slotInput.value.trim()}" slot on ${classDate}.`;
                }
            }

            if (!message && normClass) {
                const cConflict = existingAssignments.find(a =>
                    normalizeClassLabel(a.class_name) === normClass &&
                    a.class_date === classDate &&
                    normalizeSlot(a.time_slot) === normSlot &&
                    (!normSection || !a.section || a.section === normSection) &&
                    (!normBranch || !a.branch || a.branch === normBranch)
                );
                if (cConflict) {
                    message = `${normClass}${normSection ? ' (Sec ' + normSection + ')' : ''} already has "${cConflict.subject}" assigned with ${cConflict.teacher_name} in the "${slotInput.value.trim()}" slot on ${classDate}.`;
                }
            }
        }

        if (conflictAlert && conflictMsg) {
            if (message) {
                conflictMsg.textContent = message;
                conflictAlert.classList.remove('d-none');
            } else {
                conflictMsg.textContent = '';
                conflictAlert.classList.add('d-none');
            }
        }

        return Boolean(message);
    }

    if (teacherSelect) {
        teacherSelect.addEventListener('change', function () {
            rebuildClassDropdown();
            syncStreamField();
            checkScheduleConflict();
        });
    }

    [classSelect, sectionInput, streamInput, dateInput, slotInput].forEach(el => {
        if (!el) return;
        el.addEventListener('change', function () {
            syncStreamField();
            checkScheduleConflict();
        });
        el.addEventListener('input', function () {
            checkScheduleConflict();
        });
    });

    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            if (checkScheduleConflict()) {
                e.preventDefault();
                if (submitBtn) submitBtn.disabled = false;
                conflictAlert?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    rebuildClassDropdown();
    syncStreamField();
    checkScheduleConflict();
});
</script>
@endsection