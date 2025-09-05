<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;

class TokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $header = $request->header('Authorization');

        if (!$header || !str_starts_with($header, 'Bearer ')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $plain = substr($header, 7);
        $token = ApiToken::findValid($plain);

        if (!$token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        auth()->setUser($token->user);
        $token->forceFill(['last_used_at' => now()])->saveQuietly();

        return $next($request);
    }
}
