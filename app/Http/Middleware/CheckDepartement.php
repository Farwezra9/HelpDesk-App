<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckDepartement
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user && (is_null($user->department_id) || is_null($user->job_title_id))) {
            if (!$request->routeIs('setup.*') && !$request->is('logout')) {
                return redirect()->route('setup.index');
            }
        }

        return $next($request);
    }
}