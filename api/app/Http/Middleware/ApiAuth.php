<?php

namespace App\Http\Middleware;

use Closure;
use App\User;

class ApiAuth
{
    public function handle($request, Closure $next)
    {
        $token = $request->header('Authorization');
        
        if (!$token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Remove 'Bearer ' prefix if present
        $token = str_replace('Bearer ', '', $token);
        
        // Find user by token (simple implementation)
        $user = User::where('api_token', $token)->first();
        
        if (!$user) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        // Add user to request
        $request->merge(['user' => $user]);
        
        return $next($request);
    }
}
