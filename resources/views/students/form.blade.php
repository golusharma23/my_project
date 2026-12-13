@extends('dashboard')

@php
    $isEdit = isset($student) && $student;
    $isSelfEdit = !empty($isSelfEdit) || (auth()->check() && auth()->user()->role !== 'admin' && $isEdit);
    $backRoute = $isSelfEdit ? route('student.profile') : route('students.index');
    $formAction = $isSelfEdit
        ? route('student.profile.update')
        : ($isEdit ? route('students.update', $student->id) : route('students.store'));

    $classesList = [
        'Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6',
        'Class 7', 'Class 8', 'Class 9', 'Class 10', 'Class 11', 'Class 12'
    ];
    $sectionsList = ['A', 'B', 'C', 'D', 'E', 'F'];
    $statusesList = ['Active', 'Promoted', 'Passout', 'TC Issued'];
@endphp

@section('title', ($isSelfEdit ? 'Edit My Profile' : ($isEdit ? 'Edit Student' : 'Add Student')) . ' — School Students Management')
@section('page_heading', $isSelfEdit ? 'Edit My Profile' : ($isEdit ? 'Edit Student' : 'Add Student'))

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
        background: #eef2ff;
        color: #1d4ed8;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #c7d2fe;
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
        <h4 class="student-form-title">
            {{ $isSelfEdit ? 'Edit My Profile' : ($isEdit ? 'Edit Student' : 'Add Student') }}
        </h4>
        <p class="student-form-subtitle">
            {{ $isSelfEdit
                ? 'Update your personal, guardian, school academic, and previous admission details (Roll No is locked)'
                : ($isEdit ? 'Update school (1st–12th) academic record, class, section & admission info' : 'Register a new school (1st–12th) student record') }}
        </p>
    </div>

    <a href="{{ $backRoute }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ $isSelfEdit ? 'Back to My Profile' : 'Back to List' }}
    </a>
</div>

<form action="{{ $formAction }}"
      method="POST"
      enctype="multipart/form-data"
      id="studentFormEl"
      onsubmit="handleStudentFormSubmit(this)">
    @csrf
    @if($isEdit || $isSelfEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <!-- Left Column: Personal, Guardian & Previous Academic History -->
        <div class="col-lg-6">
            <div class="form-section-card">
                <div class="form-section-header">
                    <h6 class="form-section-title">Personal & Guardian Details</h6>
                    <span class="badge bg-light text-muted border fw-normal">Required: *</span>
                </div>

                <div class="form-section-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="studentNameInput" class="form-label fw-medium">Full Name *</label>
                            <input type="text"
                                   id="studentNameInput"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $student->name ?? '') }}"
                                   placeholder="Enter student full name"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="studentEmailInput" class="form-label fw-medium">Email *</label>
                            <input type="email"
                                   id="studentEmailInput"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $student->email ?? '') }}"
                                   placeholder="student@example.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="studentPhoneInput" class="form-label fw-medium">Student Mobile</label>
                            <input type="text"
                                   id="studentPhoneInput"
                                   name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $student->phone ?? '') }}"
                                   placeholder="10-digit mobile number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="studentGenderSelect" class="form-label fw-medium">Gender</label>
                            <select id="studentGenderSelect"
                                    name="gender"
                                    class="form-select @error('gender') is-invalid @enderror">
                                <option value="">Select</option>
                                <option value="Male" {{ old('gender', $student->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $student->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $student->gender ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="guardianNameInput" class="form-label fw-medium">Father / Guardian Name</label>
                            <input type="text"
                                   id="guardianNameInput"
                                   name="guardian_name"
                                   class="form-control @error('guardian_name') is-invalid @enderror"
                                   value="{{ old('guardian_name', $student->guardian_name ?? '') }}"
                                   placeholder="Parent or guardian name">
                            @error('guardian_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="guardianPhoneInput" class="form-label fw-medium">Guardian Phone</label>
                            <input type="text"
                                   id="guardianPhoneInput"
                                   name="guardian_phone"
                                   class="form-control @error('guardian_phone') is-invalid @enderror"
                                   value="{{ old('guardian_phone', $student->guardian_phone ?? '') }}"
                                   placeholder="Emergency / parent contact">
                            @error('guardian_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="studentAddressTextarea" class="form-label fw-medium">Address</label>
                            <textarea id="studentAddressTextarea"
                                      name="address"
                                      rows="2"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="Enter residential / correspondence address">{{ old('address', $student->address ?? '') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Previous Admission History Card -->
            <div class="form-section-card">
                <div class="form-section-header">
                    <h6 class="form-section-title">Previous Year Admission & School History</h6>
                    <span class="badge bg-light text-secondary border fw-normal">Optional</span>
                </div>

                <div class="form-section-body">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="prevAdmissionYearInput" class="form-label fw-medium">Previous Admission Year</label>
                            <input type="text"
                                   id="prevAdmissionYearInput"
                                   name="previous_admission_year"
                                   class="form-control @error('previous_admission_year') is-invalid @enderror"
                                   value="{{ old('previous_admission_year', $student->previous_admission_year ?? '') }}"
                                   placeholder="e.g. 2025 or 2025-26">
                            @error('previous_admission_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-7">
                            <label for="previousDetailsInput" class="form-label fw-medium">Previous Class / School Details</label>
                            <input type="text"
                                   id="previousDetailsInput"
                                   name="previous_details"
                                   class="form-control @error('previous_details') is-invalid @enderror"
                                   value="{{ old('previous_details', $student->previous_details ?? '') }}"
                                   placeholder="e.g. Class 10th (88%) — St. Xavier School">
                            @error('previous_details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: School Academic Details & Profile Photo -->
        <div class="col-lg-6">
            <div class="form-section-card">
                <div class="form-section-header">
                    <h6 class="form-section-title">School Academic Details (1st – 12th)</h6>
                    <span class="badge bg-primary-subtle text-primary border fw-normal">SCHOOL</span>
                </div>

                <div class="form-section-body">
                    <div class="row g-3">
                        <!-- Roll No & Current Admission Year -->
                        <div class="col-md-6">
                            <label for="studentRollNoInput" class="form-label fw-medium d-flex align-items-center justify-content-between">
                                <span>Roll No / Scholar No</span>
                                @if($isSelfEdit)
                                    <span class="badge bg-light text-secondary border fw-normal">
                                        <i class="bi bi-lock-fill me-1"></i>Locked
                                    </span>
                                @endif
                            </label>

                            @if($isSelfEdit)
                                <input type="text"
                                       id="studentRollNoInput"
                                       class="form-control bg-light text-muted"
                                       value="{{ $student->roll_no ?? 'Not Assigned' }}"
                                       disabled
                                       readonly>
                            @else
                                <input type="text"
                                       id="studentRollNoInput"
                                       name="roll_no"
                                       class="form-control @error('roll_no') is-invalid @enderror"
                                       value="{{ old('roll_no', $student->roll_no ?? '') }}"
                                       placeholder="e.g. SCH-1024">
                                @error('roll_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="admissionYearInput" class="form-label fw-medium">Current Admission Year</label>
                            <input type="text"
                                   id="admissionYearInput"
                                   name="admission_year"
                                   class="form-control @error('admission_year') is-invalid @enderror"
                                   value="{{ old('admission_year', $student->admission_year ?? date('Y')) }}"
                                   placeholder="e.g. 2026 or 2026-27">
                            @error('admission_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Class 1st to 12th -->
                        <div class="col-md-6">
                            <label for="studentClassSelect" class="form-label fw-medium">Class (1st – 12th)</label>
                            <select id="studentClassSelect"
                                    name="student_class"
                                    class="form-select @error('student_class') is-invalid @enderror">
                                <option value="">Select Class</option>
                                @foreach($classesList as $cls)
                                    <option value="{{ $cls }}" {{ old('student_class', $student->student_class ?? '') == $cls ? 'selected' : '' }}>
                                        {{ $cls }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_class')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stream (For 11th–12th) -->
                        <div class="col-md-6">
                            <label for="studentBranchInput" class="form-label fw-medium">Stream (For 11th–12th)</label>
                            <input type="text"
                                   id="studentBranchInput"
                                   name="branch"
                                   list="streamSuggestions"
                                   class="form-control @error('branch') is-invalid @enderror"
                                   value="{{ old('branch', $student->branch ?? '') }}"
                                   placeholder="e.g. PCM, PCB, Commerce, Arts">
                            <datalist id="streamSuggestions">
                                <option value="PCM (Science)">
                                <option value="PCB (Biology)">
                                <option value="Commerce">
                                <option value="Arts / Humanities">
                            </datalist>
                            @error('branch')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Section -->
                        <div class="col-md-6">
                            <label for="studentSectionSelect" class="form-label fw-medium">Section</label>
                            <select id="studentSectionSelect"
                                    name="section"
                                    class="form-select @error('section') is-invalid @enderror">
                                <option value="">Select Section</option>
                                @foreach($sectionsList as $sec)
                                    <option value="{{ $sec }}" {{ old('section', $student->section ?? '') == $sec ? 'selected' : '' }}>
                                        Section {{ $sec }}
                                    </option>
                                @endforeach
                            </select>
                            @error('section')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Academic Status -->
                        <div class="col-md-6">
                            <label for="academicStatusSelect" class="form-label fw-medium">Status</label>
                            @if($isSelfEdit)
                                <input type="text"
                                       class="form-control bg-light text-muted"
                                       value="{{ $student->academic_status ?? 'Active' }}"
                                       disabled
                                       readonly>
                            @else
                                <select id="academicStatusSelect"
                                        name="academic_status"
                                        class="form-select @error('academic_status') is-invalid @enderror">
                                    @foreach($statusesList as $st)
                                        <option value="{{ $st }}" {{ old('academic_status', $student->academic_status ?? 'Active') == $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <!-- Profile Photo -->
                        <div class="col-12">
                            <label for="profileImageInput" class="form-label fw-medium">Profile Photo</label>
                            <input type="file"
                                   id="profileImageInput"
                                   name="profile_image"
                                   class="form-control @error('profile_image') is-invalid @enderror"
                                   accept="image/*"
                                   onchange="previewSelectedStudentImage(this)">
                            @error('profile_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @php
                                $existingPhotoUrl = ($isEdit && !empty($student->profile_image))
                                    ? asset('storage/' . $student->profile_image)
                                    : null;
                            @endphp

                            <div class="photo-preview-box">
                                <img id="livePhotoPreview"
                                     src="{{ $existingPhotoUrl ?? '' }}"
                                     alt="Profile Preview"
                                     class="photo-preview-thumb"
                                     style="{{ $existingPhotoUrl ? '' : 'display: none;' }}">

                                <div id="livePhotoPlaceholder"
                                     class="photo-preview-placeholder"
                                     style="{{ $existingPhotoUrl ? 'display: none;' : '' }}">
                                    PHOTO
                                </div>

                                <div class="small">
                                    <div class="fw-semibold text-dark" id="photoPreviewLabel">
                                        {{ $existingPhotoUrl ? 'Current Profile Photo' : 'No Photo Selected' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 11.5px;">
                                        JPG, PNG, or WEBP (Max 2MB). Live preview updates automatically.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-actions-bar">
        <div class="small text-muted">
            {{ $isSelfEdit
                ? 'Updating your personal student profile'
                : ($isEdit ? 'Editing record #' . $student->id : 'Creating a new school student record') }}
        </div>
        <div class="d-flex gap-2">
            <a href="{{ $backRoute }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit"
                    id="studentSubmitBtn"
                    class="btn btn-primary"
                    data-submitting-text="{{ ($isEdit || $isSelfEdit) ? 'Updating...' : 'Saving...' }}">
                {{ $isSelfEdit ? 'Save Profile Changes' : ($isEdit ? 'Update Student' : 'Save Student') }}
            </button>
        </div>
    </div>
</form>

<script>
    function previewSelectedStudentImage(input) {
        const previewImg = document.getElementById('livePhotoPreview');
        const placeholder = document.getElementById('livePhotoPlaceholder');
        const label = document.getElementById('photoPreviewLabel');

        if (!input || !input.files || !input.files[0]) return;

        const file = input.files[0];
        if (!file.type || !file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            if (previewImg) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
            }
            if (placeholder) placeholder.style.display = 'none';
            if (label) label.textContent = 'Selected: ' + file.name;
        };
        reader.readAsDataURL(file);
    }

    function handleStudentFormSubmit(form) {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.innerText = btn.getAttribute('data-submitting-text') || 'Saving...';
        }
    }
</script>
@endsection
