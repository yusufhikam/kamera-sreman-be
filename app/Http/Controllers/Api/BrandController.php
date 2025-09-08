<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BrandService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function __construct(protected BrandService $brandService){}

    public function index():JsonResponse{
        $brands = $this->brandService->getBrands();

        return response()->json([
            'success' => true,
            'message' => 'Brands Fetched Successfully',
            'data' => $brands
        ]);
    }
}