<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;
use Auth;

class EmailIsVerified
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
        if (! $user ||
            ($user instanceof MustVerifyEmail &&
            ! $user->hasVerifiedEmail())) {
                
            if($request->expectsJson()) {
                abort(403, 'Your email address is not verified.');
            } else {

                switch ($guard) {
                    case 'admin':
                        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.".verification.notice");
                    case 'web':
                        return redirect()->route(USER_ROUTE_NAME_PREFIX.".verification.notice");
                    default:
                        return redirect()->route('verification.notice');
                }
            }
        }

        return $next($request);
    }
}
