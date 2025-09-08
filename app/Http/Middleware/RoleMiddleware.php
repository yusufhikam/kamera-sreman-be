<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {

        // cek user login
        if(!$request->user()){
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please login first',

            ], 401);
        }

        // cek role user
        if($request->user()->role !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You are not allowed to access this page.',
            ], 403);
        }
        return $next($request);
    }
}