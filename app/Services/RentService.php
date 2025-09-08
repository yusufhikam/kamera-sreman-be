<?php

namespace App\Services;

use App\Models\Rent;
use App\Models\User;
use App\Repositories\Interfaces\RentRepositoryInterface;
use Carbon\Carbon;
// use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RentService
{
    public function __construct(
        protected RentRepositoryInterface $rentRepository,
    ) {}

    /**
     * * Create new rent transaction
     * @param Request $request
     * @return Rent
     */
    public function store(Request $request): Rent
    {
        $userId = Auth::id();

        abort_if(!$userId, 401, "Unauthorized");

        $cashPayment = $request->payment_method === "cash";

        $rentData = [
            "user_id" => $userId,
            "start_date" => $request->start_date,
            "end_date" => $request->end_date,
            "jaminan" => $request->jaminan,
            "total_price" => $this->calculateTotal($request),
            "rent_status" => "pending",
            "payment_status" => $cashPayment ? "confirmed" : "pending",
            "payment_method" => $request->payment_method,
        ];

        // simpan rent
        $rent = $this->rentRepository->store($rentData);

        $invCode = "INV-" . Str::ulid();

        $rent->update([
            "inv_code" => $invCode,
        ]);

        // simpan rent Items
        foreach ($request->items as $item) {
            $this->rentRepository->storeRentItem($rent, $item);
        }

        return $rent;
    }

    /** Calculate total
     * @param Request $request
     * @return int | float
     */
    protected function calculateTotal($request): int|float
    {
        $days =
            Carbon::parse($request->start_date)->diffInDays(
                Carbon::parse($request->end_date),
            ) + 1;

        $totalPrice = 0;

        foreach ($request->items as $item) {
            $totalPrice += $item["price"] * $days;
        }

        return $totalPrice;
    }

    /**
     * * Get user rents transaction
     * @return LengthAwarePaginator
     */

    public function getUserRents(array $filters = []): LengthAwarePaginator
    {
        return $this->rentRepository->getUserRents($filters);
    }

    /**
     * * Get user detail rent
     * @param int $rentId
     * @param int $userId
     * @return Rent
     */
    public function getUserDetailRent(int $rentId, int $userId): Rent
    {
        return $this->rentRepository->getUserDetailRent($rentId, $userId);
    }

    /**
     * * Upload Payment Proof
     * @param int $rentId, Request $request
     * @return Rent
     */

    public function uploadPaymentProof(
        int $userId,
        int $rentId,
        Request $request,
    ): Rent {
        // **TODO: upload file payment proof
        if ($request->hasFile("payment_proof")) {
            $path = $request
                ->file("payment_proof")
                ->store("payment_proof", "public");
        } else {
            throw new \Exception("Payment proof is required");
        }

        // $path = $file->store('payment_proof', 'public');

        // **TODO: update payment proof

        $rent = $this->rentRepository->uploadPaymentProof($userId, $rentId, [
            "payment_proof" => $path,
            "payment_status" => "waiting_confirmation",
            // 'rent_status' => 'pending'
        ]);

        return $rent;
    }

    /**
     * * CANCEL RENT TRANSACTION
     * @param int $rentId
     * @param int $userId
     * @return Rent
     */

    public function cancelRent(int $rentId, int $userId): Rent
    {
        abort_if(!$userId, 401, "User not authenticated");

        return $this->rentRepository->cancelRent($rentId, $userId);
    }
}