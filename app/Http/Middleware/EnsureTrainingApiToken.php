<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrainingApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.training_api.token');
        $provided = (string) $request->bearerToken();

        if ($expected === '') {
            return response()->json(['message' => 'The training API is not configured.'], 503);
        }

        if ($provided === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}
