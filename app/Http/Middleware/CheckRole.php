<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // التحقق من وجود الجلسة
        if (!session()->has('role')) {
            abort(403, 'غير مصرح لك بالدخول إلى هذه الصفحة.');
        }

        // التحقق من أن دور المستخدم موجود ضمن الأدوار المسموح لها
        // $roles الآن مصفوفة تحتوي على جميع الأدوار من الرابط
        if (!in_array(session('role'), $roles)) {
            abort(403, 'غير مصرح لك بالدخول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}