<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CameraResource;
use App\Http\Resources\UnitResource;
use App\Models\Camera;
use App\Models\Unit;
use App\Services\CameraService;
use App\Services\UnitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function __construct(protected UnitService $unitService) {}
    public function index(Request $request): JsonResponse
    {
        $filtersParam = $request->only(["category", "brand", "search"]);

        $units = $this->unitService->getUnits($filtersParam);

        return response()->json([
            "success" => true,
            "message" => "Units Fetched Successfully",
            // 'data' => UnitResource::collection($units),
            "data" => $units,
            // 'pagination' => [
            //     'current_page' => $units->currentPage(),
            //     'last_page' => $units->lastPage(),
            //     'per_page' => $units->perPage(),
            //     'total' => $units->total()
            // ]
        ]);
    }

    public function show(Unit $unit): JsonResponse
    {
        $unit->load([
            "brand",
            "category",
            "photos",
            "termsConditions",
            "rentItems:id,rent_id,unit_id",
            "rentItems.rent:id,start_date,end_date,rent_status",
        ]);

        return response()->json([
            "success" => true,
            "message" => "Detail unit Fetched Successfully",
            "data" => new UnitResource($unit),
        ]);
    }
}