<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use LogicException;
use Symfony\Component\HttpFoundation\Response;

class SetBusinessPermissionTeam
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $businessId = $user?->getAttribute('business_id');

        if ($user !== null && ! \is_string($businessId)) {
            throw new LogicException('Authenticated users must belong to a business.');
        }

        setPermissionsTeamId($businessId);
        $user?->unsetRelation('roles')->unsetRelation('permissions');

        try {
            return $next($request);
        } finally {
            setPermissionsTeamId(null);
        }
    }
}
