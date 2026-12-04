<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenAuth
{
    /**
     * Authenticate API requests via Bearer token (tb_api_tokens) or active web session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();
        if (! $bearer) {
            if (Auth::check()) {
                return $next($request);
            }

            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated. Token Bearer wajib disertakan.',
            ], 401);
        }

        $hashed = hash('sha256', $bearer);
        $apiToken = ApiToken::with('user')
            ->where('token', $hashed)
            ->first();

        if (! $apiToken || ! $apiToken->user || ($apiToken->expires_at && $apiToken->expires_at->isPast())) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid atau telah kedaluwarsa.',
            ], 401);
        }

        $apiToken->forceFill(['last_used_at' => now()])->save();
        Auth::setUser($apiToken->user);

        return $next($request);
    }
}
