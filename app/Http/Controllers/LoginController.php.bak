<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\ClassAssignment;
use App\Models\Student;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LoginController extends Controller
{
    private const USER_PROFILE_ACTIONS = [
        'PROFILE_UPDATED',
        'USER_PROFILE_UPDATED',
        'USER_REGISTERED',
        'PASSWORD_RESET_SELF',
    ];

    private function ensureAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
    }

    private function findAuthStudent(): Student
    {
        $user = Auth::user();

        $student = Student::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->first();

        if (!$student) {
            abort(404, 'Student profile not found.');
        }

        return $student;
    }

    private function commonRules(?int $ignoreStudentId = null, ?int $ignoreUserId = null): array
    {
        $emailRule = ['required', 'email'];
        $rollRule  = ['nullable', 'string', 'max:100'];

        if ($ignoreStudentId) {
            $emailRule[] = Rule::unique('students', 'email')->ignore($ignoreStudentId);
            $rollRule[]  = Rule::unique('students', 'roll_no')->ignore($ignoreStudentId);
        } else {
            $emailRule[] = 'unique:students,email';
            $rollRule[]  = 'unique:students,roll_no';
        }

        $rules = [
            'name'                    => 'required|string|max:255',
            'roll_no'                 => $rollRule,
            'email'                   => $emailRule,
            'phone'                   => 'nullable|string|max:20',
            'guardian_name'           => 'nullable|string|max:255',
            'guardian_phone'          => 'nullable|string|max:20',
            'gender'                  => 'nullable|string|max:30',
            'section'                 => 'nullable|string|max:30',
            'admission_year'          => 'nullable|string|max:20',
            'previous_admission_year' => 'nullable|string|max:20',
            'previous_details'        => 'nullable|string|max:500',
            'academic_status'         => 'nullable|string|max:40',
            'address'                 => 'nullable|string|max:1000',
            'profile_image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        if ($ignoreUserId) {
            $rules['email'][] = Rule::unique('users', 'email')->ignore($ignoreUserId);
        }

        return $rules;
    }

    private function schoolRules(?int $ignoreStudentId = null): array
    {
        return array_merge($this->commonRules($ignoreStudentId), [
            'student_class' => 'nullable|string|max:50',
        ]);
    }

    private function attachLinkedUserAndPhoto(Request $request, array $validated, ?Student $existing = null): array
    {
        $linkedUser = User::where('email', $validated['email'])->first();
        if ($linkedUser) {
            $validated['user_id'] = $linkedUser->id;
        }

        if ($request->hasFile('profile_image')) {
            if ($existing && $existing->profile_image) {
                Storage::disk('public')->delete($existing->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('students', 'public');
        }

        return $validated;
    }

    public function login()
    {
        return view('login');
    }

    public function Auth(Request $req)
    {
        $credentials = $req->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $req->boolean('remember'))) {
            $req->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('dashboard');
            }

            if (Auth::user()->role === 'teacher') {
                return redirect()->route('teacher.classes.index');
            }

            return redirect()->route('student.profile');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    public function signup()
    {
        return view('signup');
    }

    public function register(Request $req)
    {
        $req->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = new User();
        $user->name = $req->name;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->role = 'student';
        $user->save();

        AuditLogger::record('USER_REGISTERED', 'User', $user->id, "Registered user/student account: {$user->email}");

        return redirect()->route('login')->with('success', 'Account created successfully. Please log in.');
    }

    public function showForgotPassword()
    {
        return view('forgot_password');
    }

    public function resetForgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email'      => 'required|email|exists:users,email',
            'identifier' => 'required|string|max:120',
            'password'   => 'required|string|min:6|confirmed',
        ], [
            'email.exists'        => 'No account found with this email address.',
            'identifier.required' => 'Please enter your registered Roll No or Phone number for verification.',
            'password.confirmed'  => 'New password and confirmation do not match.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        $student = Student::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->first();

        $idInput = strtolower(trim($validated['identifier']));
        $matchesRoll  = $student && $student->roll_no && strtolower(trim($student->roll_no)) === $idInput;
        $matchesPhone = $student && $student->phone && strtolower(trim($student->phone)) === $idInput;

        if (!$matchesRoll && !$matchesPhone) {
            return back()->withErrors([
                'identifier' => 'Verification failed: Roll No or Phone does not match this account.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        AuditLogger::record('PASSWORD_RESET_SELF', 'User', $user->id, "User reset password via self-verification: {$user->email}");

        return redirect()->route('login')->with('success', 'Password reset successfully. Please log in with your new password.');
    }

    public function adminResetUserPassword(Request $request, $id)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $targetUser = User::findOrFail($id);
        $targetUser->password = Hash::make($validated['new_password']);
        $targetUser->save();

        AuditLogger::record('ADMIN_PASSWORD_RESET', 'User', $targetUser->id, "Admin reset password for {$targetUser->email}");

        return back()->with('success', "Password updated for {$targetUser->email}.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    public function dashboard()
    {
        $this->ensureAdmin();

        $schoolStudentsCount = Student::count();
        $activeStudentsCount = Student::where(function ($q) {
            $q->whereNull('academic_status')->orWhere('academic_status', 'Active');
        })->count();

        $schoolTeachersCount = User::where('role', 'teacher')->count();

        $todayClassesCount = ClassAssignment::whereDate('class_date', now()->toDateString())
            ->count();

        $teacherProfiles = User::where('role', 'teacher')
            ->withCount('classAssignments')
            ->latest()
            ->limit(6)
            ->get();

        $recentAlerts = AuditLog::latest()
            ->whereNotIn('action', self::USER_PROFILE_ACTIONS)
            ->where(function ($q) {
                $q->whereNull('description')
                    ->orWhere('description', 'not like', '%updated own profile%');
            })
            ->limit(4)
            ->get();

        return view('dashboard', compact(
            'schoolStudentsCount',
            'activeStudentsCount',
            'schoolTeachersCount',
            'todayClassesCount',
            'teacherProfiles',
            'recentAlerts'
        ));
    }

    public function profileUpdatesPage()
    {
        $this->ensureAdmin();

        $profileLogs = AuditLog::latest()
            ->where(function ($q) {
                $q->whereIn('action', self::USER_PROFILE_ACTIONS)
                    ->orWhere('description', 'like', '%updated own profile%');
            })
            ->paginate(20);

        return view('admin.profile_updates', compact('profileLogs'));
    }

    public function myProfile()
    {
        $student = $this->findAuthStudent();

        return view('students.show', compact('student'));
    }

    public function editMyProfile()
    {
        $student = $this->findAuthStudent();

        return view('students.school_form', [
            'student'    => $student,
            'isSelfEdit' => true,
        ]);
    }

    public function updateMyProfile(Request $request)
    {
        $user = Auth::user();
        $student = $this->findAuthStudent();

        $rules = $this->schoolRules($student->id);
        $rules['email'] = [
            'required',
            'email',
            Rule::unique('students', 'email')->ignore($student->id),
            Rule::unique('users', 'email')->ignore($user->id),
        ];
        unset($rules['roll_no']);

        $validated = $request->validate($rules);
        unset($validated['roll_no'], $validated['academic_status']);

        $validated = $this->attachLinkedUserAndPhoto($request, $validated, $student);
        $validated['user_id'] = $user->id;
        $validated['academic_status']  = $student->academic_status ?: 'Active';

        $student->update($validated);

        $userChanged = ($user->name !== $validated['name']) || ($user->email !== $validated['email']);
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        AuditLogger::record('PROFILE_UPDATED', 'Student', $student->id, "Student updated own profile: {$student->name}");

        if ($userChanged) {
            AuditLogger::record('USER_PROFILE_UPDATED', 'User', $user->id, "User updated account details: {$user->name} ({$user->email})");
        }

        return redirect()->route('student.profile')->with('success', 'Your profile has been updated successfully!');
    }

    // =========================================================================
    // SCHOOL STUDENT MANAGEMENT (1st - 12th)
    // =========================================================================

    public function schoolStudentsIndex()
    {
        $this->ensureAdmin();

        $students = Student::latest()->get();


        return view('students.school_index', compact('students'));
    }

    public function createSchoolStudent()
    {
        $this->ensureAdmin();

        return view('students.school_form', ['student' => null]);
    }

    public function storeSchoolStudent(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate($this->schoolRules());
        $validated['academic_status']  = $validated['academic_status'] ?? 'Active';
        $validated = $this->attachLinkedUserAndPhoto($request, $validated);

        unset($validated['branch']);
        $student = Student::create($validated);

        AuditLogger::record('CREATE_SCHOOL_STUDENT', 'Student', $student->id, "Added school student: {$student->name}");

        return redirect()->route('school.students.index')->with('success', 'School student added successfully!');
    }

    public function editSchoolStudent($id)
    {
        $this->ensureAdmin();

        $student = Student::findOrFail($id);

        return view('students.school_form', compact('student'));
    }

    public function updateSchoolStudent(Request $request, $id)
    {
        $this->ensureAdmin();

        $student = Student::findOrFail($id);
        $validated = $request->validate($this->schoolRules($student->id));
        $validated['academic_status']  = $validated['academic_status'] ?? ($student->academic_status ?: 'Active');
        $validated = $this->attachLinkedUserAndPhoto($request, $validated, $student);

        $student->update($validated);

        AuditLogger::record('UPDATE_SCHOOL_STUDENT', 'Student', $student->id, "Updated school student: {$student->name}");

        return redirect()->route('school.students.index')->with('success', 'School student updated successfully!');
    }

    public function exportSchoolCsv()
    {
        $this->ensureAdmin();


        AuditLogger::record('EXPORT_SCHOOL_CSV', 'Student', null, "Exported {$students->count()} school student records.");

        return response()->streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Roll No', 'Email', 'Class', 'Section', 'Stream', 'Guardian Name', 'Guardian Phone', 'Admission Year', 'Status']);

            foreach ($students as $s) {
                fputcsv($handle, [
                    $s->id,
                    $s->name,
                    $s->roll_no,
                    $s->email,
                    $s->student_class,
                    $s->section,
                    $s->branch,
                    $s->guardian_name,
                    $s->guardian_phone,
                    $s->admission_year,
                    $s->academic_status,
                ]);
            }
            fclose($handle);
        }, 'school_students_' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function promoteSchoolClass(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'from_class' => 'required|string|max:50',
            'to_class'   => 'required|string|max:50',
            'section'    => 'nullable|string|max:30',
            'new_year'   => 'nullable|string|max:20',
        ]);

            $query = Student::query()
        ->where('student_class', $validated['from_class'])
            ->where(function ($q) {
                $q->whereNull('academic_status')->orWhere('academic_status', 'Active');
            });

        if (!empty($validated['section'])) {
            $query->where('section', $validated['section']);
        }

        $count = $query->count();

        if ($count === 0) {
            return back()->with('error', 'No active school students found matching the selected source class/section.');
        }

        $query->each(function (Student $student) use ($validated) {
            $updates = [
                'previous_admission_year' => $student->admission_year ?: $student->previous_admission_year,
                'previous_details'        => trim(($student->student_class ?? '') . ($student->section ? ' - Sec ' . $student->section : '')),
                'student_class'           => $validated['to_class'],
            ];

            if (!empty($validated['new_year'])) {
                $updates['admission_year'] = $validated['new_year'];
            }

            if (strtolower(trim($validated['to_class'])) === 'passout') {
                $updates['academic_status'] = 'Passout';
            }

            $student->update($updates);
        });

        AuditLogger::record(
            'PROMOTE_SCHOOL_CLASS',
            'Student',
            null,
            "Promoted {$count} school students from {$validated['from_class']} to {$validated['to_class']}."
        );

        return back()->with('success', "{$count} school student(s) updated from {$validated['from_class']} to {$validated['to_class']}.");
    }

    // =========================================================================
    // SHARED SHOW & DELETE
    // =========================================================================

    public function showStudent($id)
    {
        $student = Student::findOrFail($id);

        $isAdmin = Auth::user()->role === 'admin';
        $isOwner = ($student->user_id && (int) $student->user_id === (int) Auth::id())
            || ($student->email === Auth::user()->email);

        if (!$isAdmin && !$isOwner) {
            abort(403, 'You can only view your own profile.');
        }

        return view('students.show', compact('student'));
    }

    public function deleteStudent($id)
    {
        $this->ensureAdmin();

        $student = Student::findOrFail($id);
        $studentName = $student->name;
        $studentId   = $student->id;

        if ($student->profile_image) {
            Storage::disk('public')->delete($student->profile_image);
        }

        $student->delete();

        AuditLogger::record('SOFT_DELETE_STUDENT', 'Student', $studentId, "Soft-deleted student: {$studentName}");

        return redirect()->route('school.students.index')->with('success', 'Student moved to trash (soft-deleted) successfully!');
    }
}