<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Please login.'], 401);
        }

        if (! in_array($user->role, $roles, true)) {
            return response()->json(['message' => 'You cannot do this.'], 403);
        }

        return $next($request);
    }
}