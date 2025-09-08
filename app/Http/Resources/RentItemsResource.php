<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentItemsResource extends JsonResource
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
            "rent_id" => $this->rent_id,
            "unit_id" => $this->unit_id,
            "rent" => $this->whenLoaded("rent", [
                "id" => $this->rent->id,
                "start_date" => $this->rent->start_date,
                "end_date" => $this->rent->end_date,
                "rent_status" => $this->rent->rent_status,
            ]),
        ];
    }
}