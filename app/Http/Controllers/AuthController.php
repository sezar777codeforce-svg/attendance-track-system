<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SessionManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLogin(
        Request $request,
        SessionManager $sessions
    ) {
        $user = $sessions->getAuthenticatedUser($request);

        if ($user) {
            return redirect()->route('dashboard');
        }

        // Remove an old or invalid session.
        if ($request->session()->has('user_id')) {
            $sessions->terminate($request);
        }

        return view('auth.login');
    }

    /**
     * Authenticate the user and create a session.
     */
    public function login(
        Request $request,
        SessionManager $sessions
    ) {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ], [
            'login_id.required' => 'يرجى إدخال البريد الإلكتروني أو الرقم الجامعي.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
        ]);

        $user = User::where('email', $request->login_id)->first();

        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'بيانات الدخول غير صحيحة.');
        }

        if ($user->status !== 'نشط') {
            return back()
                ->withInput()
                ->with('error', 'هذا الحساب معطل. يرجى مراجعة الإدارة.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withInput()
                ->with('error', 'بيانات الدخول غير صحيحة.');
        }

        // Create the authenticated session.
        $sessions->startForUser($request, $user);

        return redirect()
            ->route('dashboard')
            ->with('success', 'تم تسجيل الدخول بنجاح');
    }

    /**
     * Log the user out and destroy the session.
     */
    public function logout(
        Request $request,
        SessionManager $sessions
    ) {
        $sessions->terminate($request);

        return redirect()
            ->route('login')
            ->with('success', 'تم تسجيل الخروج بنجاح');
    }
}
