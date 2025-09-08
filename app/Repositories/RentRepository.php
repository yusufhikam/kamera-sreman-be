<?php  

namespace App\Repositories;

use App\Models\Category;
use App\Models\Rent;
use App\Models\RentItem;
use App\Models\Unit;
use App\Models\User;
use App\Repositories\Interfaces\RentRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class RentRepository implements RentRepositoryInterface{

    /**
     * * Create new rent transaction
     *  @param array $data
     *  @return Rent
     */ 
    public function store(array $data): Rent{
        $rent = Rent::create($data);
        
        return $rent;
    }

    /**
     * * Create new rent item
     *  @param Rent $rent
     *  @param array $data
     *  @return RentItem
     */
    public function storeRentItem(Rent $rent, array $data): RentItem{

        $category = Category::findOrFail($data['category_id']);

        $unitType = $category->parent ? "{$category->parent->name} > {$category->name}" : $category->name;

        $rentItem = $rent->rentItems()->create([
            'unit_id' => $data['unit_id'],
            'unit_name' => $data['name'],
            'unit_type' => $unitType,
            'price' => $data['price']
        ]);

        return $rentItem;
    }

    /** 
     * * Get user rents
     * @return LengthAwarePaginator
    */
    public function getUserRents(array $filters = []): LengthAwarePaginator{

        $userId = Auth::id();
        
        $rent = Rent::where('user_id', $userId)
                    ->with([
                        'rentItems', 
                        'rentItems.unit:id,name,brand_id,category_id,price_per_day,slug', 
                        'rentItems.unit.photos:id,path,unit_id', 
                        'rentItems.unit.category:id,name,parent_id', 
                        'rentItems.unit.category.parent:id,name', 
                        'rentItems.unit.brand:id,name'
                    ])
                    ->orderBy('updated_at', 'desc');
        
        // ? Filter by rent status [pending, acctive, done, canceled]
        if(!empty($filters['rent_status'])){
            $rent->where('rent_status', $filters['rent_status']);
        }
        // ? filter by payment status [pending, paid, confirmed, waiting_confirmation, failed]
        if(!empty($filters['payment_status'])){
            $rent->where('payment_status', $filters['payment_status']);
        }


        return $rent->paginate(10);
    }

    /**
     * * Get user detail rent
     * @param int $rentId
     * @param int $userId
     * @return Rent
    */
    public function getUserDetailRent(int $rentId, int $userId): Rent{
        $rent = Rent::where('id', $rentId)
                        ->where('user_id', $userId)
                        ->where('payment_status', 'paid')
                        ->orWhere('payment_status', 'confirmed')
                        ->with([
                            'user', 
                            'rentItems', 
                            'rentItems.unit', 
                            'rentItems.unit.photos:id,path,unit_id', 
                            'rentItems.unit.category:id,name,parent_id', 
                            'rentItems.unit.category.parent:id,name', 
                            'rentItems.unit.brand:id,name'
                        ])
                        ->firstOrFail();
        return $rent;
    }


    /** 
     * *Upload Payment Proof
     * @param int $rentId
     * @param array $data
     * @return Rent
    */

    public function uploadPaymentProof(int $userId, int $rentId, array $data): Rent{
        
        $rent = Rent::where('id', $rentId)
                    ->where('user_id', $userId)
                    ->where('payment_method', 'bank_transfer')
                    ->where('payment_status', 'pending')
                    ->firstOrFail();

        // * update payment proof
        $rent->update($data);

        return $rent->fresh();
    }

    /**
     * * CANCEL RENT TRANSACTION
     * @param int $rentId
     * @param int $userId
     * @return Rent
    */
    public function cancelRent(int $rentId, int $userId): Rent{

        $rent = Rent::where('user_id', $userId)
                        ->where('id', $rentId)
                        ->where('payment_status', 'pending')
                        ->orWhere('payment_status', 'confirmed')
                        // ->whereIn('payment_status', ['pending','confirmed'])
                        ->firstOrFail();

        
        
        $rent->update([
            'payment_status' => 'canceled',
            'rent_status' => 'canceled'
        ]);

        return $rent;
    }
}