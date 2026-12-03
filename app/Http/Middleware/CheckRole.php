<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Get the authenticated user
        $user = $request->user();

        // Check if user has one of the allowed roles
        if (!$user || !in_array($user->role, $roles)) {

            return response()->json([
                'message' => 'You are not authorized to access this resource.'
            ], 403);
        }

        // Allow request to continue
        return $next($request);
    }
}
