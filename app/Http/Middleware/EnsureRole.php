<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Usage: ->middleware('role:admin,menu_manager'). Admin always passes. */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $role = $request->user()?->role;
        abort_unless($role && ($role === 'admin' || in_array($role, $roles, true)), 403);
        return $next($request);
    }
}
