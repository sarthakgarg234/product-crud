<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $limit = (int) config('app.idle_timeout', 5) * 60;
            $last = $request->session()->get('last_activity_at');

            if ($last && (time() - $last) > $limit) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return $request->expectsJson()
                    ? response()->json(['message' => 'Session expired.'], 401)
                    : redirect()->route('login', ['inactive' => 1]);
            }

            $request->session()->put('last_activity_at', time());
        }

        return $next($request);
    }
}