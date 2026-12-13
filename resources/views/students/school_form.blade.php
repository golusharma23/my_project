@extends('dashboard')

@php
    $isEdit = isset($student) && $student;
    $isSelfEdit = !empty($isSelfEdit) || (auth()->check() && auth()->user()->role !== 'admin' && $isEdit);
    $backRoute = $isSelfEdit ? route('student.profile') : route('school.students.index');
    $formAction = $isSelfEdit
        ? route('student.profile.update')
        : ($isEdit ? route('school.students.update', $student->id) : route('school.students.store'));

    $classesList = [
        'Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6',
        'Class 7', 'Class 8', 'Class 9', 'Class 10', 'Class 11', 'Class 12'
    ];
    $sectionsList = ['A', 'B', 'C', 'D', 'E', 'F'];
    $statusesList = ['Active', 'Promoted', 'Passout', 'TC Issued'];
    $currentClassVal = old('student_class', $student->student_class ?? '');
    $showStreamInitially = preg_match('/\b(11|12)\b/', (string) $currentClassVal) === 1;
@endphp

@section('title', ($isSelfEdit ? 'Edit School Profile' : ($isEdit ? 'Edit School Student' : 'Add School Student')) . ' — Students Management')
@section('page_heading', $isSelfEdit ? 'Edit School Profile' : ($isEdit ? 'Edit School Student' : 'Add School Student'))

@section('content')
<style>
    .student-form-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .student-form-title {
        font-size: 21px;
        font-weight: 700;
        color: #111827;
        margin: 0;
        letter-spacing: -0.015em;
    }

    .student-form-subtitle {
        font-size: 12.5px;
        color: #6b7280;
        margin: 2px 0 0;
    }

    .form-section-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        margin-bottom: 18px;
    }

    .form-section-header {
        padding: 13px 18px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        margin: 0;
    }

    .form-section-body {
        padding: 18px;
    }

    .photo-preview-box {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        margin-top: 10px;
    }

    .photo-preview-thumb {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #d1d5db;
        background: #ffffff;
        flex-shrink: 0;
    }

    .photo-preview-placeholder {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #047857;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #a7f3d0;
        flex-shrink: 0;
    }

    .form-actions-bar {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
</style>

<div class="student-form-header">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h4 class="student-form-title">
                {{ $isSelfEdit ? 'Edit School Profile' : ($isEdit ? 'Edit School Student' : 'Add School Student') }}
            </h4>
            <span class="badge bg-success-subtle text-success border">SCHOOL (1st – 12th)</span>
        </div>
        <p class="student-form-subtitle">
            Class-wise school records (Stream appears only for Class 11 & 12; custom & select supported)
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ $backRoute }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ $isSelfEdit ? 'Back to Profile' : 'School List' }}
        </a>
    </div>
</div>

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" onsubmit="disableSchoolSubmit(this)">
    @csrf
    @if($isEdit || $isSelfEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="form-section-card">
                <div class="form-section-header">
                    <h6 class="form-section-title">Student & Guardian Details</h6>
                    <span class="badge bg-light text-muted border fw-normal">Required: *</span>
                </div>
                <div class="form-section-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Student Full Name *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $student->name ?? '') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $student->email ?? '') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Parent / Guardian Name</label>
                            <input type="text" name="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror"
                                   value="{{ old('guardian_name', $student->guardian_name ?? '') }}" placeholder="Father / Mother / Guardian">
                            @error('guardian_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Parent / Guardian Phone</label>
                            <input type="text" name="guardian_phone" class="form-control @error('guardian_phone') is-invalid @enderror"
                                   value="{{ old('guardian_phone', $student->guardian_phone ?? '') }}" placeholder="Parent contact number">
                            @error('guardian_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Student Phone (Optional)</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $student->phone ?? '') }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Gender</label>
                            <input type="text" name="gender" list="schoolGenderList" class="form-control @error('gender') is-invalid @enderror"
                                   value="{{ old('gender', $student->gender ?? '') }}" placeholder="Select or type custom">
                            <datalist id="schoolGenderList">
                                <option value="Male">
                                <option value="Female">
                                <option value="Other">
                            </datalist>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-medium">Residential Address</label>
                            <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $student->address ?? '') }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section-card">
                <div class="form-section-header">
                    <h6 class="form-section-title">Previous Year Admission Details</h6>
                    <span class="badge bg-light text-secondary border fw-normal">Optional</span>
                </div>
                <div class="form-section-body">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-medium">Previous Admission Year</label>
                            <input type="text" name="previous_admission_year" list="schoolPrevYearList"
                                   class="form-control @error('previous_admission_year') is-invalid @enderror"
                                   value="{{ old('previous_admission_year', $student->previous_admission_year ?? '') }}"
                                   placeholder="Select or type year">
                            <datalist id="schoolPrevYearList">
                                <option value="2025-26">
                                <option value="2024-25">
                                <option value="2023-24">
                            </datalist>
                            @error('previous_admission_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-medium">Previous Year / School Details (Custom)</label>
                            <input type="text" name="previous_details" class="form-control @error('previous_details') is-invalid @enderror"
                                   value="{{ old('previous_details', $student->previous_details ?? '') }}"
                                   placeholder="Type custom previous class / school / note">
                            @error('previous_details')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-section-card">
                <div class="form-section-header">
                    <h6 class="form-section-title">School Class & Section Details</h6>
                    <span class="badge bg-success-subtle text-success border fw-normal">Custom + Select</span>
                </div>
                <div class="form-section-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium d-flex justify-content-between">
                                <span>Admission / Roll No</span>
                                @if($isSelfEdit)<span class="badge bg-light text-secondary border fw-normal"><i class="bi bi-lock-fill me-1"></i>Locked</span>@endif
                            </label>
                            @if($isSelfEdit)
                                <input type="text" class="form-control bg-light text-muted" value="{{ $student->roll_no ?? 'Not Assigned' }}" disabled readonly>
                            @else
                                <input type="text" name="roll_no" class="form-control @error('roll_no') is-invalid @enderror"
                                       value="{{ old('roll_no', $student->roll_no ?? '') }}" placeholder="Custom roll / admission no">
                                @error('roll_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Admission Year</label>
                            <input type="text" name="admission_year" list="schoolAdmYearList"
                                   class="form-control @error('admission_year') is-invalid @enderror"
                                   value="{{ old('admission_year', $student->admission_year ?? date('Y')) }}"
                                   placeholder="Select or type year">
                            <datalist id="schoolAdmYearList">
                                <option value="2026">
                                <option value="2026-27">
                                <option value="2025">
                                <option value="2025-26">
                            </datalist>
                            @error('admission_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Class (1st – 12th or Custom)</label>
                            <input type="text" id="schoolClassField" name="student_class" list="schoolClassList"
                                   class="form-control @error('student_class') is-invalid @enderror"
                                   value="{{ $currentClassVal }}"
                                   placeholder="Select Class 1–12 or type custom"
                                   oninput="toggleSchoolStreamField()"
                                   onchange="toggleSchoolStreamField()">
                            <datalist id="schoolClassList">
                                @foreach($classesList as $cls)
                                    <option value="{{ $cls }}">
                                @endforeach
                            </datalist>
                            @error('student_class')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Section</label>
                            <input type="text" name="section" list="schoolSectionList"
                                   class="form-control @error('section') is-invalid @enderror"
                                   value="{{ old('section', $student->section ?? '') }}"
                                   placeholder="Select or type section">
                            <datalist id="schoolSectionList">
                                @foreach($sectionsList as $sec)
                                    <option value="{{ $sec }}">
                                @endforeach
                            </datalist>
                            @error('section')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Stream appears ONLY for Class 11 or Class 12 -->
                        <div class="col-md-6" id="schoolStreamWrapper" style="{{ $showStreamInitially ? '' : 'display:none;' }}">
                            <label class="form-label fw-medium">Stream (Class 11 & 12)</label>
                            <input type="text" id="schoolStreamInput" name="branch" list="schoolStreamList"
                                   class="form-control @error('branch') is-invalid @enderror"
                                   value="{{ old('branch', $student->branch ?? '') }}"
                                   placeholder="Select or type custom stream">
                            <datalist id="schoolStreamList">
                                <option value="PCM">
                                <option value="PCB">
                                <option value="Commerce">
                                <option value="Arts">
                            </datalist>
                            @error('branch')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Status</label>
                            @if($isSelfEdit)
                                <input type="text" class="form-control bg-light text-muted" value="{{ $student->academic_status ?? 'Active' }}" disabled readonly>
                            @else
                                <input type="text" name="academic_status" list="schoolStatusList"
                                       class="form-control @error('academic_status') is-invalid @enderror"
                                       value="{{ old('academic_status', $student->academic_status ?? 'Active') }}"
                                       placeholder="Select or type">
                                <datalist id="schoolStatusList">
                                    @foreach($statusesList as $st)
                                        <option value="{{ $st }}">
                                    @endforeach
                                </datalist>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-medium">Student Photo</label>
                            <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror"
                                   accept="image/*" onchange="previewSchoolImg(this)">
                            @error('profile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror

                            @php
                                $existingPhotoUrl = ($isEdit && !empty($student->profile_image))
                                    ? asset('storage/' . $student->profile_image)
                                    : null;
                            @endphp
                            <div class="photo-preview-box">
                                <img id="schoolPhotoPreview" src="{{ $existingPhotoUrl ?? '' }}" alt="Preview"
                                     class="photo-preview-thumb" style="{{ $existingPhotoUrl ? '' : 'display:none;' }}">
                                <div id="schoolPhotoPlaceholder" class="photo-preview-placeholder"
                                     style="{{ $existingPhotoUrl ? 'display:none;' : '' }}">PHOTO</div>
                                <div class="small">
                                    <div class="fw-semibold text-dark" id="schoolPhotoLabel">
                                        {{ $existingPhotoUrl ? 'Current Student Photo' : 'No Photo Selected' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 11.5px;">JPG, PNG, WEBP (Max 2MB)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions-bar">
        <div class="small text-muted">School Student Portal (1st – 12th)</div>
        <div class="d-flex gap-2">
            <a href="{{ $backRoute }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-success" data-submitting-text="{{ ($isEdit || $isSelfEdit) ? 'Updating...' : 'Saving...' }}">
                {{ $isSelfEdit ? 'Save Profile Changes' : ($isEdit ? 'Update School Student' : 'Save School Student') }}
            </button>
        </div>
    </div>
</form>

<script>
    function toggleSchoolStreamField() {
        const clsEl = document.getElementById('schoolClassField');
        const wrapper = document.getElementById('schoolStreamWrapper');
        const streamInput = document.getElementById('schoolStreamInput');
        if (!clsEl || !wrapper) return;

        const val = (clsEl.value || '').trim();
        const isSeniorSecondary = /\b(11|12)\b/.test(val);

        wrapper.style.display = isSeniorSecondary ? '' : 'none';
        if (!isSeniorSecondary && streamInput) {
            streamInput.value = '';
        }
    }

    function previewSchoolImg(input) {
        if (!input || !input.files || !input.files[0]) return;
        const file = input.files[0];
        if (!file.type || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('schoolPhotoPreview');
            const ph = document.getElementById('schoolPhotoPlaceholder');
            const lbl = document.getElementById('schoolPhotoLabel');
            if (img) { img.src = e.target.result; img.style.display = 'block'; }
            if (ph) ph.style.display = 'none';
            if (lbl) lbl.textContent = 'Selected: ' + file.name;
        };
        reader.readAsDataURL(file);
    }

    function disableSchoolSubmit(form) {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.innerText = btn.getAttribute('data-submitting-text') || 'Saving...'; }
    }

    document.addEventListener('DOMContentLoaded', toggleSchoolStreamField);
</script>
@endsection