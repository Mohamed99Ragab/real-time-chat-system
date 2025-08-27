<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminOrAgent
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !in_array($user->role?->value, [Role::Admin->value, Role::Agent->value], true)) {
        //    Auth::logout();
        //    session()->invalidate();
        //    session()->regenerateToken();
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}
