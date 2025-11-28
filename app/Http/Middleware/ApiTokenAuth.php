<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiToken; // assumes you already have this model
use Illuminate\Support\Facades\RateLimiter;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // token from header preferred, fallback to request input
        $apiToken = $request->header('X-API-Token') ?? $request->input('api_token');

        if (empty($apiToken)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = ApiToken::query()->where('token', $apiToken)->first();
        if (!$token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Daily limit check (simple counter on your ApiToken row)
        if ($token->todays_total_requests >= $token->daily_request_limit) {
            return response()->json(['message' => 'Daily request limit exceeded'], 429);
        }

        // Optionally add a more granular rate-limit (per minute) by token
        $key = sprintf('api:%s', $token->token);
        if (RateLimiter::tooManyAttempts($key, 120)) { // 120 req/min as example
            $retry = RateLimiter::availableIn($key);
            return response()->json(['message' => 'Too many requests', 'retry_after' => $retry], 429);
        }
        RateLimiter::hit($key, 60);

        // increment daily request count atomically
        $token->increment('todays_total_requests');

        // make token available downstream if useful
        $request->attributes->set('authed_token', $token);

        return $next($request);
    }
}
