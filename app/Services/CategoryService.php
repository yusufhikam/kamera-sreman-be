<?php 

namespace App\Services;

use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoryService  {
    public function __construct(protected CategoryRepositoryInterface $categoryRepository){}

    public function getCategories():Collection{
        return $this->categoryRepository->getCategories();
    }
}