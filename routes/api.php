<?php

use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CameraController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\LensController;
use App\Http\Controllers\Api\RentController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Auth\OAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(["auth:sanctum"])->get("/user", function (Request $request) {
    return response()->json([
        "success" => true,
        "message" => "User Authenticated",
        "data" => $request
            ->user()
            ->only(["id", "name", "email", "phone", "role", "google_avatar"]),
    ]);
});

Route::apiResource("/units", UnitController::class)->only("index", "show");

Route::middleware(["auth:sanctum", "role:customer"])->group(function () {
    Route::post("/checkout", [RentController::class, "store"]);
    Route::get("/rents/clear-cookie-success", [
        RentController::class,
        "clearCookieSuccess",
    ]);
    Route::apiResource("/rents", RentController::class)->only(["index"]);
    Route::post("/rents/{id}/upload", [
        RentController::class,
        "uploadPaymentProof",
    ]);
    Route::patch("/rents/{id}/cancel", [RentController::class, "cancelRent"]);
    Route::get("/rents/{id}", [RentController::class, "show"]);
});

Route::apiResource("/categories", CategoryController::class)->only(["index"]);
Route::apiResource("/brands", BrandController::class)->only(["index"]);
// Route::get('/sanctum/csrf-cookie', function () {
//     return response()->json(['success' => true, 'message' => 'CSRF token fetched successfully', 'data' => ['csrf_token' => csrf_token()]]);
// });

Route::patch("/user/add-phone", [OAuthController::class, "update"])->middleware(
    ["auth:sanctum", "role:customer"],
);

require __DIR__ . "/auth.php";
