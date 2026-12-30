<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! \in_array($user->role, $roles, true)) {
            if ($request->is('api/*') || $request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'You are not authorized to access this resource.',
                ], 403);
            }

            if (! $user) {
                return redirect()->guest(route('login'));
            }

            return response()->view('errors.403', [], 403);
        }

        return $next($request);
    }
}
