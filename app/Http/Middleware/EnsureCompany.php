<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Company;

class EnsureCompany
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('web')->check()) {
            
            $user = Auth::guard('web')->user();
            if((int)$user->account_type === 2) {
                $company = Company::where('user_id', $user->getKey())->first();
                if(!$company) {
                    return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company.edit', ['step' => 0])->with('info', 'Please provide company details to continue.');
                } else {
                    switch ((int)$company->steps_completed) {
                        case 0:
                            return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company.edit', ['step' => 1, $company->company_id])->with('info', 'Please provide company details to continue.');
                        case 1:
                            return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company.edit', ['step' => 2, $company->company_id])->with('info', 'Please provide company details to continue.');
                        case 2:
                            return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company.edit', ['step' => 3, $company->company_id])->with('info', 'Please provide company details to continue.');
                    }
                }
            }
        }
        return $next($request);
    }
}
