<?php

namespace App\Services;

use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;

class SessionManager
{
    /**
     * Start a new authenticated session.
     */
    public function startForUser(Request $request, User $user): void
    {
        // Prevent session fixation after successful login.
        $request->session()->regenerate();

        $department = $this->resolveDepartment($user);

        $request->session()->put([
            'user_id' => $user->id,
            'username' => $user->name,
            'user_email' => $user->email,
            'role' => $user->role,

            // Academic department, when applicable.
            'department_id' => $department['id'],
            'department' => $department['name'],

            // Functional module derived from the user's role.
            'module' => $this->resolveModule($user->role),
        ]);
    }

    /**
     * Return the authenticated user only when the session is valid.
     */
    public function getAuthenticatedUser(Request $request): ?User
    {
        if (
            !$request->session()->has('user_id') ||
            !$request->session()->has('role')
        ) {
            return null;
        }

        $user = User::find($request->session()->get('user_id'));

        if (!$user || $user->status !== 'نشط') {
            return null;
        }

        // Invalidate sessions if the user's role has changed.
        if ($user->role !== $request->session()->get('role')) {
            return null;
        }

        // Invalidate sessions if the assigned department changed.
        $department = $this->resolveDepartment($user);

        if (
            $request->session()->get('department_id') !=
            $department['id']
        ) {
            return null;
        }

        return $user;
    }

    /**
     * Destroy all session data and regenerate the CSRF token.
     */
    public function terminate(Request $request): void
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * Resolve the academic department.
     *
     * Students use the existing Student record.
     * Other users use the new users.department_id relationship.
     */
    private function resolveDepartment(User $user): array
    {
        if ($user->role === 'طالب') {
            $student = Student::with('department')
                ->where('university_id', $user->email)
                ->first();

            if ($student && $student->department) {
                return [
                    'id' => $student->department->id,
                    'name' => $student->department->department_name,
                ];
            }

            return [
                'id' => null,
                'name' => null,
            ];
        }

        $department = $user->department;

        return [
            'id' => $department?->id,
            'name' => $department?->department_name,
        ];
    }

    /**
     * Resolve the functional module from the user's role.
     *
     * This is separate from the academic department.
     */
    private function resolveModule(string $role): ?string
    {
        return match ($role) {
            'مدير النظام' => 'الإدارة العامة',

            'مدير المستخدمين',
            'موظف المستخدمين' => 'إدارة المستخدمين والصلاحيات',

            'مدير المواد',
            'موظف المواد' => 'إدارة المواد',

            'مدير الطلاب',
            'موظف الطلاب',
            'شؤون الطلاب' => 'إدارة الطلاب',

            'مدير المحاضرات',
            'موظف المحاضرات',
            'مدرس' => 'إدارة المحاضرات والحضور',

            'مدير الامتحانات',
            'موظف الامتحانات',
            'شؤون الامتحانات' => 'إدارة الامتحانات والدرجات',

            'طالب' => 'الطالب',

            default => null,
        };
    }
}
