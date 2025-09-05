<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('web')->check()) {
            // Disable cache for this response
            return redirect()->route('employee.login')->header('Cache-Control','no-cache, no-store, max-age=0, must-revalidate')
                                                      ->header('Pragma','no-cache')
                                                      ->header('Expires','Fri, 01 Jan 1990 00:00:00 GMT');
        }

        return $next($request);
    }
}
