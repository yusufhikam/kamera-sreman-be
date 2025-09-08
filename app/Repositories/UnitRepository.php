<?php

namespace App\Repositories;

use App\Models\Brand;
use App\Models\Camera;
use App\Models\Category;
use App\Models\Unit;
use App\Repositories\Interfaces\CameraRepositoryInterface;
use App\Repositories\Interfaces\UnitRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class UnitRepository implements UnitRepositoryInterface
{
    public function getUnits(array $filters = []): LengthAwarePaginator
    {
        $units = Unit::with([
            "brand",
            "category",
            "photos",
            "termsConditions",
            "rentItems:id,rent_id,unit_id",
            "rentItems.rent:id,start_date,end_date,rent_status",
        ]);

        // ! Filter by searching
        if (!empty($filters["search"])) {
            $search = $filters["search"];

            $units->where(function ($query) use ($search) {
                $keywords = explode(" ", $search);

                foreach ($keywords as $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->where("name", "LIKE", "%{$keyword}%")
                            ->orWhereHas("brand", function ($b) use ($keyword) {
                                $b->where("name", "LIKE", "%{$keyword}%");
                            })
                            ->orWhereHas("category", function ($c) use (
                                $keyword,
                            ) {
                                $c->where("name", "LIKE", "%{$keyword}%");
                            });
                    });
                }
            });
        }

        // ! Filter by category
        if (!empty($filters["category"])) {
            $category = Category::where(
                "slug",
                $filters["category"],
            )->firstOrFail();

            $units->where("category_id", $category->id);
        }

        // ! Filter by brand
        if (!empty($filters["brand"])) {
            $brand = Brand::where("slug", $filters["brand"])->firstOrFail();

            $units->where("brand_id", $brand->id);
        }

        return $units->orderBy("created_at", "desc")->paginate(16);
    }

    public function getDetailUnit(Unit $unit): Unit
    {
        $unit->load([
            "brand",
            "category",
            "photos",
            "termsConditions",
            "rentItems:id,rent_id,unit_id",
            "rentItems.rent:id,start_date,end_date,rent_status",
        ]);

        return $unit;
    }
}
