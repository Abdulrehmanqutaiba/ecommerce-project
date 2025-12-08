<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        try {
            $categories = Category::where('is_active', true)->get();

            return $categories->count() > 0
                ? response()->json(['status' => true, 'code' => 200, 'message' => 'Categories fetched successfully', 'data' => $categories])
                : response()->json(['status' => false, 'code' => 404, 'message' => 'categories not found', 'data' => []]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'code' => 500, 'message' => 'server error', 'error' => $th->getMessage()]);
        }
    }

    public function show($slug)
    {
        try {
            $category = Category::with(['products' => function ($query) {
                $query->where('is_active', true);
            }])->where('slug', $slug)->where('is_active', true)->first();

            return $category
                ? response()->json(['status' => true, 'code' => 200, 'message' => 'Category and products fetched successfully', 'data' => $category])
                : response()->json(['status' => false, 'code' => 404, 'message' => 'Category not found or inactive', 'data' => null]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'code' => 500, 'message' => 'Something went wrong', 'error' => $th->getMessage()]);
        }
    }
}
