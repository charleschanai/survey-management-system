<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSurveyer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || (!$request->user()->isSurveyer() && !$request->user()->isAdmin())) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'You do not have permission to access this area.'], 403);
            }
            abort(403, 'You do not have permission to access this area.');
        }
        return $next($request);
    }
}