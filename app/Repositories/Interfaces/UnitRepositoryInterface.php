<?php 

namespace App\Repositories\Interfaces;

use App\Models\Camera;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface UnitRepositoryInterface{

    /**
     * *Get all units with pagination and filtering
     * @param array $filter
     * @return LengthAwarePaginator
    */
    public function getUnits(array $filter): LengthAwarePaginator;

    public function getDetailUnit(Unit $unit):Unit;
}