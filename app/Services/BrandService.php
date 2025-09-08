<?php
    
namespace App\Services;

use App\Repositories\Interfaces\BrandRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BrandService {
    public function __construct(protected BrandRepositoryInterface $brandRepository){}


    public function getBrands():Collection{
        return $this->brandRepository->getBrands();
    }
}