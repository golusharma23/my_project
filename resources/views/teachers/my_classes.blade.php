@extends('dashboard')

@section('title', 'Teacher Dashboard & Classes')
@section('page_heading', 'Teacher Dashboard')

@section('content')
@php
    $teacherUser = $teacher ?? auth()->user();
    $uniqueCode = $teacherUser->teacher_code ?? ('TCH-' . $teacherUser->id);
    $todayStr = now()->toDateString();

    $allTeacherItems = method_exists($assignments, 'getCollection')
        ? $assignments->getCollection()
        : collect($assignments);

    $todayCount = $allTeacherItems->filter(function ($row) use ($todayStr) {
        return !empty($row->class_date) && \Carbon\Carbon::parse($row->class_date)->toDateString() === $todayStr;
    })->count();

    $completedCount = $allTeacherItems->where('status', 'completed')->count();
    $proxyOrHandedCount = $allTeacherItems->filter(function ($row) use ($teacherUser) {
        $handoverId = $row->handed_over_to_teacher_id ?? $row->handed_over_to ?? null;
        return ($row->status ?? '') === 'handed_over'
            || (!is_null($handoverId) && (int) $handoverId === (int) $teacherUser->id);
    })->count();
    $totalCount = method_exists($assignments, 'total') ? $assignments->total() : $allTeacherItems->count();
@endphp

{{-- Teacher Identity & Quick Actions --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h4 class="mb-0 fw-bold">{{ $teacherUser->name }}</h4>
                <span class="badge bg-dark text-white">{{ $uniqueCode }}</span>
                <span class="badge bg-success-subtle text-success border">{{ $teacherUser->status ?? 'Active' }}</span>
            </div>
            <div class="small text-muted mt-1">
                <span>ID: <strong>#{{ $teacherUser->id }}</strong></span>
                <span class="mx-1">•</span>
                <span>Session: <strong>{{ $teacherUser->academic_year ?? '2026-27' }}</strong></span>
                <span class="mx-1">•</span>
                <span>Scope: <strong>{{ is_array($teacherUser->assigned_classes ?? null) ? implode(', ', $teacherUser->assigned_classes) : ($teacherUser->assigned_classes ?? 'All School Classes') }}</strong></span>
                <span class="mx-1">•</span>
                <span>Subjects: <strong>{{ is_array($teacherUser->subjects ?? null) ? implode(', ', $teacherUser->subjects) : ($teacherUser->subjects ?? '-') }}</strong></span>
            </div>
            <div class="small text-muted mt-1">
                <span>Phone: <strong>{{ $teacherUser->phone ?? '-' }}</strong></span>
                <span class="mx-1">•</span>
                <span>Qualification: <strong>{{ $teacherUser->qualification ?? '-' }}</strong></span>
                @if(!empty($teacherUser->address))
                    <span class="mx-1">•</span>
                    <span>Location: <strong>{{ $teacherUser->address }}</strong></span>
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('teacher.profile') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-person-circle me-1"></i>Edit Profile
            </a>
        </div>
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

{{-- 4 KPI Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Today's Classes</div>
                <div class="fs-3 fw-bold text-primary mt-1">{{ $todayCount }}</div>
                <small class="text-muted">{{ now()->format('d M Y') }}</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Total Assigned</div>
                <div class="fs-3 fw-bold text-dark mt-1">{{ $totalCount }}</div>
                <small class="text-muted">Assigned & Proxy slots</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Completed</div>
                <div class="fs-3 fw-bold text-success mt-1">{{ $completedCount }}</div>
                <small class="text-muted">Classes marked completed</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Proxy / Handovers</div>
                <div class="fs-3 fw-bold text-warning mt-1">{{ $proxyOrHandedCount }}</div>
                <small class="text-muted">Handed over or proxy taken</small>
            </div>
        </div>
    </div>
</div>

{{-- Filter Tabs + Class Schedule Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-semibold">My Assigned & Proxy Classes</span>
        <div class="btn-group btn-group-sm" role="group" aria-label="Class Filter Tabs">
            <button type="button" class="btn btn-dark active" data-filter="all" onclick="filterTeacherClasses('all', this)">All</button>
            <button type="button" class="btn btn-outline-dark" data-filter="today" onclick="filterTeacherClasses('today', this)">Today</button>
            <button type="button" class="btn btn-outline-dark" data-filter="completed" onclick="filterTeacherClasses('completed', this)">Completed</button>
            <button type="button" class="btn btn-outline-dark" data-filter="handover" onclick="filterTeacherClasses('handover', this)">Proxy / Handover</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="teacherClassesTable">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Class & Section</th>
                    <th>Stream</th>
                    <th>Subject</th>
                    <th>Date & Slot</th>
                    <th>Type / Handover</th>
                    <th>Status</th>
                    @if(\Illuminate\Support\Facades\Route::has('teacher.classes.status'))
                        <th class="pe-3">Edit Notes, Status & Handover</th>
                    @else
                        <th class="pe-3">Notes</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $index => $item)
                    @php
                        $handoverId = $item->handed_over_to_teacher_id ?? $item->handed_over_to ?? null;
                        $isProxy = !is_null($handoverId) && (int) $handoverId === (int) $teacherUser->id;
                        $isToday = !empty($item->class_date) && \Carbon\Carbon::parse($item->class_date)->toDateString() === $todayStr;
                        $status = $item->status ?? 'scheduled';
                        $isHandoverRow = ($status === 'handed_over') || $isProxy;
                    @endphp
                    <tr class="teacher-class-row"
                        data-today="{{ $isToday ? '1' : '0' }}"
                        data-status="{{ $status }}"
                        data-handover="{{ $isHandoverRow ? '1' : '0' }}">
                        <td class="ps-3 text-muted">
                            {{ method_exists($assignments, 'firstItem') ? $assignments->firstItem() + $index : $index + 1 }}
                        </td>
                        <td>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <span class="fw-semibold">{{ $item->class_name }}</span>
                                @if($item->section)
                                    <span class="badge bg-light text-dark border">Sec {{ $item->section }}</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $item->branch ?? '-' }}</td>
                        <td class="fw-medium">{{ $item->subject }}</td>
                        <td>
                            <div>{{ $item->class_date ? \Carbon\Carbon::parse($item->class_date)->format('d M Y') : '-' }}</div>
                            <small class="text-muted">{{ $item->time_slot }}</small>
                        </td>
                        <td class="small">
                            @if($isProxy)
                                <span class="badge bg-info-subtle text-info border">Proxy Class</span>
                                @if(!empty($item->teacher->name))
                                    <div class="text-muted mt-1">
                                        From: {{ $item->teacher->name }}
                                        @if(!empty($item->teacher->teacher_code))
                                            ({{ $item->teacher->teacher_code }})
                                        @endif
                                    </div>
                                @endif
                            @else
                                <span class="badge bg-light text-dark border">Assigned</span>
                                @if($status === 'handed_over' && !empty($item->handedOverTo->name))
                                    <div class="text-warning-emphasis mt-1">
                                        Handed to: {{ $item->handedOverTo->name }}
                                        @if(!empty($item->handedOverTo->teacher_code))
                                            ({{ $item->handedOverTo->teacher_code }})
                                        @endif
                                    </div>
                                @endif
                            @endif
                        </td>
                        <td>
                            @if($status === 'completed')
                                <span class="badge bg-success-subtle text-success border">Completed</span>
                            @elseif($status === 'handed_over')
                                <span class="badge bg-warning-subtle text-warning border">Handed Over</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border">Scheduled</span>
                            @endif
                        </td>
                        @if(\Illuminate\Support\Facades\Route::has('teacher.classes.status'))
                            <td class="pe-3">
                                <form action="{{ route('teacher.classes.status', $item->id) }}" method="POST" class="d-flex flex-wrap align-items-center gap-1">
                                    @csrf
                                    <input type="text"
                                           name="notes"
                                           value="{{ $item->notes }}"
                                           class="form-control form-control-sm"
                                           style="width: 165px;"
                                           placeholder="Topic / Class notes">

                                    <select name="status" class="form-select form-select-sm" style="width: 125px;">
                                        <option value="scheduled" {{ $status === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="handed_over" {{ $status === 'handed_over' ? 'selected' : '' }}>Handed Over</option>
                                    </select>

                                    @if(isset($otherTeachers) && $otherTeachers->isNotEmpty())
                                        <select name="handed_over_to" class="form-select form-select-sm" style="width: 165px;">
                                            <option value="">-- Handover To --</option>
                                            @foreach($otherTeachers as $ot)
                                                <option value="{{ $ot->id }}" {{ (int) ($handoverId ?? 0) === (int) $ot->id ? 'selected' : '' }}>
                                                    {{ $ot->name }}{{ !empty($ot->teacher_code) ? ' (' . $ot->teacher_code . ')' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif

                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </form>
                            </td>
                        @else
                            <td class="pe-3 small text-muted">{{ $item->notes ?? '-' }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            No classes assigned to you yet.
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
    function filterTeacherClasses(mode, btnEl) {
        const buttons = document.querySelectorAll('[data-filter]');
        buttons.forEach(b => {
            b.classList.remove('btn-dark', 'active');
            b.classList.add('btn-outline-dark');
        });
        if (btnEl) {
            btnEl.classList.remove('btn-outline-dark');
            btnEl.classList.add('btn-dark', 'active');
        }

        const rows = document.querySelectorAll('.teacher-class-row');
        rows.forEach(row => {
            const isToday = row.dataset.today === '1';
            const status = row.dataset.status || '';
            const isHandover = row.dataset.handover === '1';

            let show = true;
            if (mode === 'today') show = isToday;
            else if (mode === 'completed') show = status === 'completed';
            else if (mode === 'handover') show = isHandover;

            row.style.display = show ? '' : 'none';
        });
    }
</script>
@endsection