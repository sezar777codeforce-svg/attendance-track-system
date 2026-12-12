<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureExamStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if user is logged in
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        // 2. Allowed roles for the Exam block (Manager + Employee + Legacy name)
        // Teacher is NOT included here — teacher's view-only access is handled separately in routes.
        $allowedRoles = [
            'مدير النظام',       // Super Admin
            'مدير الامتحانات',    // Exams Manager
            'موظف الامتحانات',    // Exams Employee
            'شؤون الامتحانات',    // Legacy name (backward compatibility with old data)
        ];

        if (!in_array(session('role'), $allowedRoles, true)) {
            abort(403, 'هذه الصفحة مخصصة لمدير وموظفي الامتحانات.');
        }

        return $next($request);
    }
}