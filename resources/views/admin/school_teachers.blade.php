@extends('dashboard')

@section('title', 'School Teachers')
@section('page_heading', 'School Teachers Management')

@section('content')
@php
    $sessionSuggestions = ['2025-26', '2026-27', '2027-28'];
@endphp

<style>
    .teacher-avatar-lg {
        width: 78px;
        height: 78px;
        border-radius: 16px;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
    }
    .teacher-avatar-fallback {
        width: 78px;
        height: 78px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        background: #eef2ff;
        color: #3730a3;
        border: 1px solid #c7d2fe;
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0 fw-bold">School Teachers (1st–12th)</h4>
        <small class="text-muted">Manage teacher IDs, profile photos, locations, custom sessions, subjects & class scope</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.school.teacher.assignments.index') }}" class="btn btn-outline-primary btn-sm">
            Assign School Classes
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

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent fw-semibold">Add School Teacher Profile</div>
    <div class="card-body">
        <form action="{{ route('admin.school.teachers.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf

            {{-- 1. Identity & Login --}}
            <div class="col-md-3">
                <label class="form-label">Unique Teacher ID <span class="text-danger">*</span></label>
                <input type="text" name="teacher_code" value="{{ old('teacher_code') }}" class="form-control" placeholder="e.g. SCH-T-101" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Teacher Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Sunita Verma" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Email (Login ID) <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="e.g. sunita.school@example.com" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
            </div>

            {{-- 2. Contact, Qualification & Session --}}
            <div class="col-md-3">
                <label class="form-label">Phone / Mobile <span class="text-danger">*</span></label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="e.g. 9876543210" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Qualification / Role</label>
                <input type="text" name="qualification" value="{{ old('qualification') }}" class="form-control" list="qualificationList" placeholder="e.g. M.Sc. B.Ed (PGT)">
                <datalist id="qualificationList">
                    <option value="B.Ed (PRT)">
                    <option value="B.Ed (TGT)">
                    <option value="M.Sc., B.Ed (PGT)">
                    <option value="M.A., B.Ed (PGT)">
                    <option value="MCA / B.Tech (Computer)">
                </datalist>
            </div>

            <div class="col-md-3">
                <label class="form-label">Academic Year / Session <span class="text-danger">*</span></label>
                <input type="text" name="academic_year" value="{{ old('academic_year', '2026-27') }}" class="form-control" list="sessionList" placeholder="Custom session (e.g. 2026-27)" required>
                <datalist id="sessionList">
                    @foreach($sessionSuggestions as $sess)
                        <option value="{{ $sess }}">
                    @endforeach
                </datalist>
                <div class="form-text">Editable every year/session</div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Joining Date & Status</label>
                <div class="input-group">
                    <input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}" class="form-control">
                    <select name="status" class="form-select">
                        <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="On Leave" {{ old('status') === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                        <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            {{-- 3. Subjects, Allowed Classes, Location & Photo --}}
            <div class="col-md-6">
                <label class="form-label">Subjects Taught (3–4+ or Custom, comma-separated) <span class="text-danger">*</span></label>
                <input type="text" name="subjects" value="{{ old('subjects') }}" class="form-control" placeholder="e.g. Mathematics, Science, Hindi, EVS" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Allowed Classes / Sections (e.g. Class 1 to Class 8)</label>
                <input type="text" name="assigned_classes" value="{{ old('assigned_classes') }}" class="form-control" list="classScopeList" placeholder="e.g. Class 1 to Class 8">
                <datalist id="classScopeList">
                    <option value="Class 1 to Class 8">
                    <option value="Class 1 to Class 10">
                    <option value="Class 1 to Class 12">
                    <option value="Class 9 to Class 12">
                    <option value="Class 11 to Class 12">
                </datalist>
            </div>

            <div class="col-md-6">
                <label class="form-label">Location / City & Address</label>
                <input type="text" name="address" value="{{ old('address') }}" class="form-control" placeholder="e.g. Gwalior, Madhya Pradesh — Sector / Colony">
            </div>

            <div class="col-md-6">
                <label class="form-label">Teacher Profile Photo</label>
                <input type="file" name="profile_image" class="form-control" accept="image/*">
            </div>

            <div class="col-12 d-flex justify-content-end pt-2">
                <button type="submit" class="btn btn-primary px-4">Save School Teacher</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent fw-semibold">
        School Teachers Directory ({{ method_exists($teachers, 'total') ? $teachers->total() : $teachers->count() }})
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">#</th>
                    <th>ID & Teacher</th>
                    <th>Contact & Qualification</th>
                    <th>Session</th>
                    <th>Status</th>
                    <th class="pe-3 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $index => $teacher)
                    @php
                        $photoPath = $teacher->profile_image
                            ? (str_starts_with((string) $teacher->profile_image, 'http') ? $teacher->profile_image : asset('storage/' . $teacher->profile_image))
                            : null;

                        $initials = collect(explode(' ', trim((string) $teacher->name)))
                            ->filter()
                            ->take(2)
                            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                            ->implode('');

                        $subjectsText = is_array($teacher->subjects ?? null) ? implode(', ', $teacher->subjects) : ($teacher->subjects ?? '');
                        $classesText = is_array($teacher->assigned_classes ?? null) ? implode(', ', $teacher->assigned_classes) : ($teacher->assigned_classes ?? '');
                        $locationText = $teacher->address ?? ($teacher->location ?? '');

                        $profilePayload = [
                            'id' => $teacher->id,
                            'code' => $teacher->teacher_code ?? ('TCH-' . $teacher->id),
                            'name' => $teacher->name,
                            'initials' => $initials ?: 'T',
                            'photo' => $photoPath,
                            'email' => $teacher->email,
                            'phone' => $teacher->phone ?? '-',
                            'phone_raw' => $teacher->phone ?? '',
                            'location' => $locationText ?: 'Not Provided',
                            'location_raw' => $locationText,
                            'qualification' => $teacher->qualification ?? 'School Faculty',
                            'qualification_raw' => $teacher->qualification ?? '',
                            'session' => $teacher->academic_year ?? '2026-27',
                            'joining_date' => $teacher->joining_date ? \Carbon\Carbon::parse($teacher->joining_date)->format('d M Y') : '-',
                            'joining_date_raw' => $teacher->joining_date ? \Carbon\Carbon::parse($teacher->joining_date)->format('Y-m-d') : '',
                            'status' => $teacher->status ?? 'Active',
                            'subjects' => $subjectsText ?: '-',
                            'subjects_raw' => $subjectsText,
                            'classes' => $classesText ?: '-',
                            'classes_raw' => $classesText,
                            'update_url' => route('admin.teachers.update', $teacher->id),
                        ];
                    @endphp
                    <tr>
                        <td class="ps-3 text-muted">
                            {{ method_exists($teachers, 'firstItem') ? $teachers->firstItem() + $index : $index + 1 }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($photoPath)
                                    <img src="{{ $photoPath }}" alt="{{ $teacher->name }}" class="rounded-circle border" style="width: 38px; height: 38px; object-fit: cover;">
                                @else
                                    <span class="badge rounded-circle bg-primary-subtle text-primary border d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        {{ $initials ?: 'T' }}
                                    </span>
                                @endif
                                <div>
                                    <div class="badge bg-dark-subtle text-dark border mb-1">{{ $profilePayload['code'] }}</div>
                                    <div class="fw-semibold">{{ $teacher->name }}</div>
                                    <div class="small text-muted">{{ $teacher->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div>{{ $profilePayload['phone'] }}</div>
                            <div class="text-muted">{{ $profilePayload['qualification'] }}</div>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info border">
                                {{ $profilePayload['session'] }}
                            </span>
                        </td>
                        <td>
                            @php $st = $profilePayload['status']; @endphp
                            <span class="badge {{ $st === 'Active' ? 'bg-success-subtle text-success' : ($st === 'On Leave' ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary') }} border">
                                {{ $st }}
                            </span>
                        </td>
                        <td class="pe-3 text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-teacher='@json($profilePayload)'
                                        onclick="openTeacherProfileModal(this)">
                                    Profile
                                </button>
                                <button type="button"
                                        class="btn btn-sm btn-outline-warning"
                                        data-teacher='@json($profilePayload)'
                                        onclick="openTeacherEditModal(this)">
                                    Edit
                                </button>
                                <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this school teacher account?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No school teachers added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($teachers, 'links'))
    <div class="mt-3">
        {{ $teachers->links() }}
    </div>
@endif

{{-- Teacher Profile Modal --}}
<div class="modal fade" id="teacherProfileModal" tabindex="-1" aria-labelledby="teacherProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="teacherProfileModalLabel">Teacher Profile</h5>
                    <small class="text-muted" id="tpCode"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="d-flex flex-wrap align-items-center gap-3 p-3 rounded-3 bg-light border mb-3">
                    <img id="tpPhotoImg" src="" alt="Teacher Photo" class="teacher-avatar-lg d-none">
                    <div id="tpPhotoFallback" class="teacher-avatar-fallback">T</div>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h5 class="fw-bold mb-0" id="tpName">-</h5>
                            <span class="badge bg-info-subtle text-info border" id="tpSessionBadge">-</span>
                            <span class="badge bg-success-subtle text-success border" id="tpStatusBadge">-</span>
                        </div>
                        <div class="small text-muted mt-1" id="tpEmail">-</div>
                        <div class="small text-dark mt-1">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            <span id="tpLocation">-</span>
                        </div>
                    </div>
                </div>

                <div class="row g-3 small">
                    <div class="col-md-4">
                        <div class="text-muted">Phone / Mobile</div>
                        <div class="fw-semibold" id="tpPhone">-</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">Qualification / Role</div>
                        <div class="fw-semibold" id="tpQualification">-</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">Joining Date</div>
                        <div class="fw-semibold" id="tpJoiningDate">-</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Subjects Taught</div>
                        <div class="fw-semibold" id="tpSubjects">-</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Classes & Sections</div>
                        <div class="fw-semibold" id="tpClasses">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Edit School Teacher Modal --}}
<div class="modal fade" id="teacherEditModal" tabindex="-1" aria-labelledby="teacherEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="teacherEditForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="teacherEditModalLabel">Edit School Teacher</h5>
                        <small class="text-muted">Update teacher profile, session, subjects, class scope, location & photo</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Unique Teacher ID <span class="text-danger">*</span></label>
                            <input type="text" id="teCode" name="teacher_code" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Teacher Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="teName" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Email (Login ID) <span class="text-danger">*</span></label>
                            <input type="email" id="teEmail" name="email" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Phone / Mobile <span class="text-danger">*</span></label>
                            <input type="text" id="tePhone" name="phone" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Qualification / Role</label>
                            <input type="text" id="teQualification" name="qualification" class="form-control" list="qualificationList">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Academic Year / Session <span class="text-danger">*</span></label>
                            <input type="text" id="teSession" name="academic_year" class="form-control" list="sessionList" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Joining Date</label>
                            <input type="date" id="teJoiningDate" name="joining_date" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select id="teStatus" name="status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="On Leave">On Leave</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">New Password (Optional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep same">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Subjects Taught (comma-separated) <span class="text-danger">*</span></label>
                            <input type="text" id="teSubjects" name="subjects" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Allowed Classes / Sections</label>
                            <input type="text" id="teClasses" name="assigned_classes" class="form-control" list="classScopeList">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Location / City & Address</label>
                            <input type="text" id="teLocation" name="address" class="form-control" placeholder="e.g. Gwalior, Madhya Pradesh">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Update Profile Photo (Optional)</label>
                            <input type="file" name="profile_image" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Update Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openTeacherProfileModal(btn) {
    const raw = btn.getAttribute('data-teacher');
    if (!raw) return;

    const data = JSON.parse(raw);
    const photoImg = document.getElementById('tpPhotoImg');
    const photoFallback = document.getElementById('tpPhotoFallback');

    if (data.photo) {
        photoImg.src = data.photo;
        photoImg.classList.remove('d-none');
        photoFallback.classList.add('d-none');
    } else {
        photoImg.src = '';
        photoImg.classList.add('d-none');
        photoFallback.textContent = data.initials || 'T';
        photoFallback.classList.remove('d-none');
    }

    document.getElementById('tpCode').textContent = 'Teacher ID: ' + (data.code || '-');
    document.getElementById('tpName').textContent = data.name || '-';
    document.getElementById('tpEmail').textContent = data.email || '-';
    document.getElementById('tpLocation').textContent = data.location || '-';
    document.getElementById('tpPhone').textContent = data.phone || '-';
    document.getElementById('tpQualification').textContent = data.qualification || '-';
    document.getElementById('tpJoiningDate').textContent = data.joining_date || '-';
    document.getElementById('tpSessionBadge').textContent = data.session || '-';
    document.getElementById('tpStatusBadge').textContent = data.status || '-';
    document.getElementById('tpSubjects').textContent = data.subjects || '-';
    document.getElementById('tpClasses').textContent = data.classes || '-';

    const modalEl = document.getElementById('teacherProfileModal');
    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
}

function openTeacherEditModal(btn) {
    const raw = btn.getAttribute('data-teacher');
    if (!raw) return;

    const data = JSON.parse(raw);
    const form = document.getElementById('teacherEditForm');
    if (form && data.update_url) {
        form.action = data.update_url;
    }

    document.getElementById('teCode').value = data.code || '';
    document.getElementById('teName').value = data.name || '';
    document.getElementById('teEmail').value = data.email || '';
    document.getElementById('tePhone').value = data.phone_raw || '';
    document.getElementById('teQualification').value = data.qualification_raw || '';
    document.getElementById('teSession').value = data.session || '2026-27';
    document.getElementById('teJoiningDate').value = data.joining_date_raw || '';
    document.getElementById('teStatus').value = data.status || 'Active';
    document.getElementById('teSubjects').value = data.subjects_raw || '';
    document.getElementById('teClasses').value = data.classes_raw || '';
    document.getElementById('teLocation').value = data.location_raw || '';

    const modalEl = document.getElementById('teacherEditModal');
    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
}
</script>
@endsection