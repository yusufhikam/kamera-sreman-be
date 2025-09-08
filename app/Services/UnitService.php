<?php

namespace App\Services;

use App\Models\Camera;
use App\Models\Unit;
use App\Repositories\Interfaces\CameraRepositoryInterface;
use App\Repositories\Interfaces\UnitRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UnitService {


    public function __construct(protected UnitRepositoryInterface $unitRepository) {}

    public function getUnits(array $filters = []): LengthAwarePaginator{
        return $this->unitRepository->getUnits($filters);
    }

    public function getDetailUnit(Unit $unit):Unit{
        return $this->unitRepository->getDetailUnit($unit);
    }
}