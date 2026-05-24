<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleOrPermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roleOrPermission): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401, 'Unauthorized');
        }

        // If the user has the role or permission, allow them
        if ($user->hasRole($roleOrPermission) || $user->hasPermission($roleOrPermission)) {
            return $next($request);
        }

        abort(403, 'Forbidden: You do not have the required role or permission.');
    }
}
