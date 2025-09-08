<?php  

namespace App\Repositories\Interfaces;

use App\Models\Rent;
use App\Models\RentItem;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface RentRepositoryInterface{

    /**
     * *Create new rent transaction
     * @param array $data
     * @return Rent
    */
    
    public function store(array $data): Rent;

    /**
     * *Create new rent item
     *  @param Rent $rent
     *  @param array $data
     *  @return RentItem
     */ 
    public function storeRentItem(Rent $rent, array $data): RentItem;

    /** 
     * * Get All user rents
     * @return LengthAwarePaginator
    */

    public function getUserRents( array $filters): LengthAwarePaginator;


    /**
     * * Get user detail rent
     * @param int $rentId
     * @param int $userId
     * @return Rent
    */
    public function getUserDetailRent(int $rentId, int $userId): Rent;


    /**
     * * Upload payment proof
     * @param array $data
     * @param int $rentId
     * @param int $userId
     * @return Rent
     */

    public function uploadPaymentProof(int $userId, int $rentId, array $data):Rent;

    /**
     * * Cancel rent transaction
     * @param int $rentId
     * @param int $userId
     * @return Rent
    */

    public function cancelRent(int $rentId, int $userId):Rent;
}