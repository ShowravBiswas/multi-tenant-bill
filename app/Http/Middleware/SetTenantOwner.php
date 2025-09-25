<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantOwner
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        // If authenticated and role is house_owner, set owner context to their id.
        // If super_admin, we do NOT set tenant context (so they can see all)
        if ($user && $user->isOwner()) {
            app()->instance('tenant.owner_id', $user->id);
        } elseif ($user && $user->isTenant()) {
            // tenant.user has owner_id pointing to the house_owner
            app()->instance('tenant.owner_id', $user->owner_id);
        } else {
            // no tenant context for super_admin or guest
        }
        return $next($request);
    }
}
