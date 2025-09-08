<?php

use App\Http\Controllers\Auth\OAuthController;
use App\Models\Rent;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'ok']);
});

Route::get('/auth/google/redirect', [OAuthController::class, 'redirectToGoogle']);

Route::get('/auth/google/callback', [OAuthController::class, 'handleGoogleCallback']);

Route::get('/test-invoice', function () {
    $rent = Rent::with('user')->first();
    return new \App\Mail\InvoiceMail($rent);
});