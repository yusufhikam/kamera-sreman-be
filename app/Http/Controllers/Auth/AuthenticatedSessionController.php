<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        $token = $request->user()->createToken("auth_token")->plainTextToken;

        // buat cookie dengan token
        $cookie = cookie(
            "auth_token",
            $token,
            60 * 24 * 7,
            "/",
            null,
            app()->environment("production"),
            true,
            false,
            app()->environment("production") ? "None" : "Lax",
        );

        return response()
            ->json([
                "success" => true,
                "message" => "Login Successfuly",
                "data" => $user,
            ])
            ->withCookie($cookie);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): JsonResponse
    {
        Auth::guard("web")->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // hapus cookie
        $cookie = Cookie::forget("auth_token");

        return response()
            ->json([
                "success" => true,
                "message" => "Logout Successfuly",
            ])
            ->withCookie($cookie);
    }
}