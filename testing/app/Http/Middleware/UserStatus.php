<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;

class UserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $redirectToRoute
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse|null
     */
    public function handle($request, Closure $next, $guard)
    {
        $user = Auth::guard($guard)->user();
        if ($user->status === ITEM_STATUS_INACTIVE) {
            switch ($guard) {
                case 'admin':
                    return redirect()->route(ADMIN_ROUTE_NAME_PREFIX . ".verification.notice");
                case 'web':
                    return redirect()->route(USER_ROUTE_NAME_PREFIX . ".verification.status");
                default:
                    return redirect()->route('verification.notice');
            }
        }
        return $next($request);
    }
}