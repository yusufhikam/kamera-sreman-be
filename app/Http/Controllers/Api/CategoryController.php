<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $categoryService){}

    public function index():JsonResponse{
        $categories = $this->categoryService->getCategories();

        return response()->json([
            'success' => true,
            'message' => 'Categories Fetched Successfully',
            'data' => $categories
        ]);
    }
}