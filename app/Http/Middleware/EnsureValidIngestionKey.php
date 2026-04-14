<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidIngestionKey
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $providedKey = $request->bearerToken() ?: $request->header('X-Ingestion-Key');

        if (! is_string($providedKey) || ! $this->matchesConfiguredKey($providedKey)) {
            return new JsonResponse([
                'message' => 'Unauthenticated. Provide a valid ingestion key.',
            ], 401);
        }

        return $next($request);
    }

    protected function matchesConfiguredKey(string $providedKey): bool
    {
        foreach ((array) config('ingestion.api_keys', []) as $configuredKey) {
            if (is_string($configuredKey) && $configuredKey !== '' && hash_equals($configuredKey, $providedKey)) {
                return true;
            }
        }

        return false;
    }
}
