<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfUnAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (!Auth::guard($guard)->check()) {
                \Illuminate\Support\Facades\Log::info('AUTH_CHECK_FAIL: Redirecting to login', [
                    'guard' => $guard,
                    'url' => $request->fullUrl(),
                    'session_id' => $request->session() ? $request->session()->getId() : 'N/A'
                ]);

                switch ($guard) {
                    case 'admin':
                        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.".login");
                    case 'web':
                        return redirect()->route("user.login");
                    default:
                        return redirect(RouteServiceProvider::HOME);
                }
            }
        }


        return $next($request);
    }
}
