<?php

namespace App\Http\Middleware;

use App\Services\SessionManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAuthenticated
{
    protected SessionManager $sessions;

    public function __construct(SessionManager $sessions)
    {
        $this->sessions = $sessions;
    }

    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $this->sessions->getAuthenticatedUser($request);

        if (!$user) {
            $this->sessions->terminate($request);

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'يجب تسجيل الدخول أولاً للوصول إلى هذه الصفحة.'
                );
        }

        return $next($request);
    }
}
