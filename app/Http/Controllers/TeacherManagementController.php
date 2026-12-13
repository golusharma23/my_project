<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeacherManagementController extends Controller
{
    private function ensureAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized: Admin access required.');
        }
    }

    private function ensureTeacher(): User
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            abort(403, 'Unauthorized: Teacher access required.');
        }

        return $user;
    }

    private function cleanNullable(?string $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed !== '' ? $trimmed : null;
    }

    private function storePhoto(Request $request, ?string $oldPath = null): ?string
    {
        if (!$request->hasFile('profile_image') || !$request->file('profile_image')->isValid()) {
            return $oldPath;
        }

        if ($oldPath && !str_starts_with($oldPath, 'http')) {
            Storage::disk('public')->delete(ltrim($oldPath, '/'));
        }

        return $request->file('profile_image')->store('teachers', 'public');
    }

    private function schoolRules(?int $teacherId = null): array
    {
        $codeRule  = $teacherId ? 'unique:users,teacher_code,' . $teacherId : 'unique:users,teacher_code';
        $emailRule = $teacherId ? 'unique:users,email,' . $teacherId : 'unique:users,email';
        $passRule  = $teacherId ? ['nullable', 'string', 'min:6'] : ['required', 'string', 'min:6'];

        return [
            'teacher_code'     => ['required', 'string', 'max:50', $codeRule],
            'name'             => ['required', 'string', 'max:120'],
            'email'            => ['required', 'email', 'max:150', $emailRule],
            'password'         => $passRule,
            'phone'            => ['required', 'string', 'max:25'],
            'qualification'    => ['nullable', 'string', 'max:120'],
            'academic_year'    => ['required', 'string', 'max:40'],
            'joining_date'     => ['nullable', 'date'],
            'status'           => ['nullable', 'string', 'max:30'],
            'subjects'         => ['required', 'string', 'max:500'],
            'assigned_classes' => ['nullable', 'string', 'max:500'],
        ];
    }

    private function schoolPayload(Request $request, array $data, ?User $existing = null): array
    {
        $payload = [
            'teacher_code'     => trim($data['teacher_code']),
            'name'             => trim($data['name']),
            'email'            => trim($data['email']),
            'phone'            => trim($data['phone']),
            'qualification'    => $this->cleanNullable($data['qualification'] ?? null),
            'academic_year'    => trim($data['academic_year']),
            'joining_date'     => $data['joining_date'] ?? null,
            'status'           => $data['status'] ?? 'Active',
            'subjects'         => trim($data['subjects']),
            'assigned_classes' => $this->cleanNullable($data['assigned_classes'] ?? null),
        ];

        if ($request->filled('password')) {
            $payload['password'] = Hash::make($data['password']);
        }

        return $payload;
    }

    public function schoolIndex()
    {
        $this->ensureAdmin();

        $teachers = User::where('role', 'teacher')
            ->latest()
            ->paginate(15);

        return view('admin.school_teachers', compact('teachers'));
    }

    public function storeSchool(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate($this->schoolRules());
        User::create([
            ...$this->schoolPayload($request, $data),
            'role' => 'teacher',
        ]);

        return back()->with('success', 'School teacher added successfully.');
    }

    public function updateSchool(Request $request, $id)
    {
        $this->ensureAdmin();

        $teacher = User::where('role', 'teacher')->findOrFail($id);
        $data = $request->validate($this->schoolRules($teacher->id));
        $teacher->update($this->schoolPayload($request, $data, $teacher));

        return back()->with('success', 'School teacher profile updated successfully.');
    }

    public function myProfile()
    {
        return view('teachers.my_profile', ['teacher' => $this->ensureTeacher()]);
    }

    public function updateMyProfile(Request $request)
    {
        $teacher = $this->ensureTeacher();

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'phone'         => ['required', 'string', 'max:25'],
            'qualification' => ['nullable', 'string', 'max:120'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'password'      => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $payload = [
            'name'          => trim($data['name']),
            'phone'         => trim($data['phone']),
            'qualification' => $this->cleanNullable($data['qualification'] ?? null) ?? $teacher->qualification,
        ];

        if ($request->filled('password')) {
            $payload['password'] = Hash::make($data['password']);
        }

        if ($request->hasFile('profile_image')) {
            $mapFile = storage_path('app/teacher_avatars.json');
            $map = file_exists($mapFile) ? (json_decode(file_get_contents($mapFile), true) ?: []) : [];
            if (!empty($map[(string) $teacher->id])) {
                Storage::disk('public')->delete($map[(string) $teacher->id]);
            }
            $storedPath = $request->file('profile_image')->store('teacher-profiles', 'public');
            $map[(string) $teacher->id] = $storedPath;
            file_put_contents($mapFile, json_encode($map, JSON_PRETTY_PRINT));
        }
        $teacher->update($payload);
        $teacher->refresh();

        return back()->with('success', 'Your teacher profile has been updated successfully.');
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        $teacher = User::where('role', 'teacher')->findOrFail($id);
        if ($teacher->profile_image && !str_starts_with($teacher->profile_image, 'http')) {
            Storage::disk('public')->delete(ltrim($teacher->profile_image, '/'));
        }
        $teacher->delete();

        return back()->with('success', 'School teacher removed successfully.');
    }
}