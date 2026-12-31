<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireWorkspaceSetup
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->needsWorkspaceSetup()
            && ! $request->routeIs('onboarding.*', 'settings.*', 'logout', 'profile.*', 'two-factor.*', 'theme.toggle')) {
            return redirect()->route('onboarding.index');
        }

        return $next($request);
    }
}
