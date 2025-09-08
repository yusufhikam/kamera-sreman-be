<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rent;
use App\Services\RentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentController extends Controller
{
    public function __construct(protected RentService $rentService) {}

    /**
     * *Get user All rents transaction
     * @return JsonResponse
     *
     */

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(["rent_status", "payment_status"]);

        $rents = $this->rentService->getUserRents($filters);

        return response()->json(
            [
                "success" => true,
                "message" => "Rents Fetched Successfully",
                "data" => $rents,
            ],
            200,
        );
    }

    /**
     * * Get user detail rent
     * @return JsonResponse
     */
    public function show(int $rentId): JsonResponse
    {
        $userId = Auth::id();

        $rent = $this->rentService->getUserDetailRent($rentId, $userId);

        return response()->json([
            "success" => true,
            "message" => "Detail Rent Fetched Successfully",
            "data" => $rent,
        ]);
    }

    /**
     * * Create new rent transaction
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            "start_date" => "required|date",
            "end_date" => "required|date|after:start_date",
            "jaminan" => "required|string",
            "payment_method" => "required|in:bank_transfer,cash",
            "items" => "required|array|min:1",
            "items.*.unit_id" => "required|exists:units,id",
            "items.*.category_id" => "required|exists:categories,id",
            "items.*.name" => "required|string",
            "items.*.price" => "required|numeric|min:0",
        ]);

        $transaction = $this->rentService->store($request);

        $cookie = cookie(
            "transaction_success",
            $transaction->id,
            5,
            "/",
            null,
            false,
            true,
            false,
            "lax",
        );

        return response()
            ->json([
                "success" => true,
                "message" => "Transaction Created Successfully",
                "data" => $transaction->load("rentItems"),
            ])
            ->withCookie($cookie);
    }

    /**
     * * CLEAR COOKIE TRANSACTION RENT SUCCESS
     * @return JsonResponse
     */
    public function clearCookieSuccess(): JsonResponse
    {
        $cookie = cookie()->forget("transaction_success");

        return response()
            ->json([
                "success" => true,
                "message" => "Cookie cleared successfully",
            ])
            ->withCookie($cookie);
    }

    /**
     * * Upload payment proof
     * @return JsonResponse
     *
     */
    public function uploadPaymentProof(
        int $rentId,
        Request $request,
    ): JsonResponse {
        // dd($request->all());
        $request->validate([
            "payment_proof" =>
                "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
        ]);

        $userId = Auth::id();

        $rent = $this->rentService->uploadPaymentProof(
            $userId,
            $rentId,
            $request,
        );

        return response()->json([
            "success" => true,
            "message" => "Payment proof uploaded successfully",
            "data" => $rent,
        ]);
    }

    /**
     * * Cancel rent transaction
     * @return JsonResponse
     *
     */

    public function cancelRent(int $rentId): JsonResponse
    {
        $userId = Auth::id();

        $this->rentService->cancelRent($rentId, $userId);

        return response()->json([
            "success" => true,
            "message" => "Transaction canceled successfully",
        ]);
    }
}