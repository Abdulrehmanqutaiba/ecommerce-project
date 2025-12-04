<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = product::with('category')->where('is_active', true)->get();

            return $products->count() > 0
                ? response()->json(['status' => true, 'code' => 200, 'message' => 'product detail fetch', 'data' => $products])
                : response()->json(['status' => false, 'code' => 404, 'message' => 'Product not found', 'data' => []]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'code' => 500, 'message' => 'server error', 'error' => $th->getMessage()]);
        }
    }

    public function show($slug)
    {
        try {
            $products = product::with('category')->where('slug', $slug)->where('is_active', true)->first();

            return $products
                ? response()->json(['status' => true, 'code' => 200, 'message' => 'product fetch successfully', 'data' => $products])
                : response()->json(['status' => false, 'code' => 404, 'message' => 'product is not found', 'data' => []]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'code' => 500, 'message' => 'sometime went wrong', 'error' => $th->getMessage()]);
        }
    }
}
