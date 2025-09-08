<?php

namespace App\Http\Resources;

use App\Filament\Resources\RentTransactionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "slug" => $this->slug,
            "price_per_day" => $this->price_per_day,
            "stock" => $this->stock,
            "is_ready" => $this->is_ready,
            "description" => $this->description,
            "kelengkapan" => $this->kelengkapan,
            "brand" => new BrandResource($this->whenLoaded("brand")),
            "category" => $this->whenLoaded("category", [
                "id" => $this->category->id,
                "name" => $this->category->name,
                "slug" => $this->category->slug,
                "parent_id" => $this->category->parent_id,
            ]),
            "terms_conditions" => $this->whenLoaded("termsConditions"),
            "photos" => UnitPhotoResource::collection(
                $this->whenLoaded("photos", $this->photos ?? []),
            ),
            "rent_items" => RentItemsResource::collection(
                $this->whenLoaded("rentItems", $this->rentItems ?? []),
            ),
        ];
    }
}