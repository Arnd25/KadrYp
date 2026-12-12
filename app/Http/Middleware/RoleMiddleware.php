<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        $role = $user->role;
        $value = $role instanceof \BackedEnum ? $role->value : (string) $role;

        if (! in_array($value, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
