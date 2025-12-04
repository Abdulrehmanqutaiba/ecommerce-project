<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('is_active', true)->get();
        return response()->json([
            'status' => true,
            'message' => 'product fetch is successfully',
            'data' => $products
        ]);
    }
}
