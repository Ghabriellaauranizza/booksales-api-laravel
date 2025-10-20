<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param mixed ...$roles
     * @return Response|JsonResponse
     */
    public function handle(Request $request, Closure $next, ...$roles): Response|JsonResponse
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (!in_array($user?->role, $roles)) { // null safe
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            return $next($request);
        } catch (JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => "Token is invalid or expired"
            ], 401);
        }
    }
}
