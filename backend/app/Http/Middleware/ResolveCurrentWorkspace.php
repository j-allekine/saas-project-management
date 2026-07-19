<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCurrentWorkspace
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $workspace = $request->user()
            ->workspaces()
            ->whereKey($route->parameter('workspace'))
            ->firstOrFail();

        $route->setParameter('workspace', $workspace);

        return $next($request);
    }
}
