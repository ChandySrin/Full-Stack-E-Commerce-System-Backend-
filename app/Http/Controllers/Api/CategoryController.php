<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Category::where('status', true)->latest()->paginate(12),
        ]);
    }

    public function show(Category $category): JsonResponse
    {
        abort_unless($category->status, 404);

        return response()->json([
            'success' => true,
            'data' => $category->load(['products' => fn ($query) => $query->where('status', true)]),
        ]);
    }
}
