<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureAdminOrSuperadmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            abort(403);
        }

        $role = Auth::user()->role;
        if (!in_array($role, ['admin', 'superadmin'], true)) {
            abort(403);
        }

        return $next($request);
    }
}


