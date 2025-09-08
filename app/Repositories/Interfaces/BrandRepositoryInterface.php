<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface BrandRepositoryInterface{
    
    /**
     * *Get all brands
     * @return Collection
    */
    public function getBrands():Collection;
}