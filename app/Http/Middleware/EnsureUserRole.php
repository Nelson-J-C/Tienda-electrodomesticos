<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // ============================
        // USER MUST BE AUTHENTICATED
        // ============================
        if (!$user) {
            return redirect()->route('login');
        }

        // =========================
        // ROLE MUST MATCH EXACTLY
        // =========================
        if ($user->role !== $role) {
            abort(403);
        }

        return $next($request);
    }
}
