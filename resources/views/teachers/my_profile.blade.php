@extends('dashboard')

@section('title', 'My Teacher Profile')
@section('page_heading', 'My Teacher Profile')

@section('content')
@php
    $avatarMapFile = storage_path('app/teacher_avatars.json');
    $avatarMap = file_exists($avatarMapFile) ? (json_decode(file_get_contents($avatarMapFile), true) ?: []) : [];
    $rawImage = trim((string) ($avatarMap[(string) $teacher->id] ?? ($teacher->profile_image ?? '')));
    $photoPath = null;
    if ($rawImage !== '') {
        if (str_starts_with($rawImage, 'http://') || str_starts_with($rawImage, 'https://')) {
            $photoPath = $rawImage;
        } else {
            $cleanPath = preg_replace('#^(public/|storage/)#', '', ltrim($rawImage, '/'));
            $photoPath = asset('storage/' . $cleanPath);
        }
    }
    $employeeId = $teacher->teacher_code ?? ('TCH-' . $teacher->id);
@endphp

<style>
    .teacher-profile-card {
        border-radius: 14px;
    }
    .teacher-field-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 6px;
    }
    .teacher-info-row {
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .teacher-info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="mb-1 fw-bold">My Teacher Profile</h4>
        <div class="text-muted">Manage your profile photo, contact details, address, qualification, and password</div>
    </div>
    <a href="{{ route('teacher.classes.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm teacher-profile-card h-100">
            <div class="card-body p-4 text-center">
                @if($photoPath)
                    <img src="{{ $photoPath }}?v={{ $teacher->updated_at?->timestamp ?? time() }}"
                         alt="{{ $teacher->name }}"
                         class="rounded-circle border mb-3"
                         style="width: 116px; height: 116px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 116px; height: 116px; font-size: 34px;">
                        {{ strtoupper(substr($teacher->name, 0, 1)) }}
                    </div>
                @endif

                <h5 class="fw-bold fs-4 mb-2">{{ $teacher->name }}</h5>
                <div class="d-flex justify-content-center flex-wrap gap-2 mb-2">
                    <span class="badge bg-dark text-white px-3 py-2 text-nowrap">Employee ID: {{ $employeeId }}</span>
                    <span class="badge bg-success-subtle text-success border px-3 py-2">{{ $teacher->status ?? 'Active' }}</span>
                </div>
                <div class="text-muted mb-3">{{ $teacher->email }}</div>

                <hr>

                <div class="text-start">
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Employee ID</span>
                        <span class="fw-semibold fs-6">{{ $employeeId }}</span>
                    </div>
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Phone / Mobile</span>
                        <span class="fw-semibold fs-6">{{ $teacher->phone ?? '-' }}</span>
                    </div>
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Qualification</span>
                        <span class="fw-semibold fs-6">{{ $teacher->qualification ?? '-' }}</span>
                    </div>
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Address / Location</span>
                        <span class="fw-semibold fs-6">{{ $teacher->address ?? '-' }}</span>
                    </div>
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Joining Date</span>
                        <span class="fw-semibold fs-6">{{ !empty($teacher->joining_date) ? \Carbon\Carbon::parse($teacher->joining_date)->format('d M Y') : '-' }}</span>
                    </div>
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Academic Session</span>
                        <span class="fw-semibold fs-6">{{ $teacher->academic_year ?? '2026-27' }}</span>
                    </div>
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Subjects</span>
                        <span class="fw-semibold fs-6">{{ is_array($teacher->subjects ?? null) ? implode(', ', $teacher->subjects) : ($teacher->subjects ?? '-') }}</span>
                    </div>
                    <div class="teacher-info-row">
                        <span class="text-muted small d-block">Assigned Class Scope</span>
                        <span class="fw-semibold fs-6">{{ is_array($teacher->assigned_classes ?? null) ? implode(', ', $teacher->assigned_classes) : ($teacher->assigned_classes ?? '-') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm teacher-profile-card h-100">
            <div class="card-header bg-transparent py-3 px-4 fw-semibold fs-6">Edit Personal Details</div>
            <div class="card-body p-4">
                <form action="{{ route('teacher.profile.update') }}" method="POST" enctype="multipart/form-data" class="row g-4">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label class="teacher-field-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="form-control form-control-lg" required>
                    </div>

                    <div class="col-md-6">
                        <label class="teacher-field-label">Phone / Mobile <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $teacher->phone) }}" class="form-control form-control-lg" required>
                    </div>

                    <div class="col-md-6">
                        <label class="teacher-field-label">Qualification</label>
                        <input type="text" name="qualification" value="{{ old('qualification', $teacher->qualification) }}" class="form-control form-control-lg">
                    </div>

                    <div class="col-md-6">
                        <label class="teacher-field-label">Location / City & Address</label>
                        <input type="text" name="address" value="{{ old('address', $teacher->address) }}" class="form-control form-control-lg" placeholder="e.g. Gwalior, Madhya Pradesh">
                    </div>

                    <div class="col-12">
                        <label class="teacher-field-label">Profile Photo (JPG, PNG, WEBP — max 5 MB)</label>
                        <input type="file" name="profile_image" id="teacherProfilePhotoInput" class="form-control form-control-lg" accept="image/jpeg,image/png,image/webp,image/gif">
                    </div>

                    <div class="col-md-6">
                        <label class="teacher-field-label">New Password (Optional)</label>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Leave blank to keep current">
                    </div>

                    <div class="col-md-6">
                        <label class="teacher-field-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Re-enter new password">
                    </div>

                    <div class="col-12 d-flex justify-content-end pt-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('teacherProfilePhotoInput');
    if (!input) return;

    input.addEventListener('change', function (e) {
        const file = e.target.files && e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
            const cardBody = input.closest('.row')?.parentElement?.previousElementSibling?.querySelector('.card-body');
            if (!cardBody) return;

            let img = cardBody.querySelector('img');
            if (!img) {
                const initialCircle = cardBody.querySelector('.rounded-circle');
                if (initialCircle) {
                    img = document.createElement('img');
                    img.className = 'rounded-circle border mb-3';
                    img.style.width = '116px';
                    img.style.height = '116px';
                    img.style.objectFit = 'cover';
                    initialCircle.replaceWith(img);
                }
            }
            if (img) {
                img.src = ev.target.result;
                img.alt = 'Selected Profile Photo';
            }
        };
        reader.readAsDataURL(file);
    });
});
</script>