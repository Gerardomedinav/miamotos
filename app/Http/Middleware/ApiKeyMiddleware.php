<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $configuredKey = (string) config('services.mia_api.key', '');
        if ($configuredKey === '') {
            return response()->json(['message' => 'API key not configured on server.'], 503);
        }

        $provided = (string) ($request->bearerToken() ?: $request->header('X-API-Key', ''));

        if ($provided === '' || ! hash_equals($configuredKey, $provided)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        return $next($request);
    }
}
