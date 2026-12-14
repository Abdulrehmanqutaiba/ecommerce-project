<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        // 1. Validation: Data sahi hai ya nahi?
        $validator = Validator::make($request->all(), [
            'address' => 'required|string',
            'items' => 'required|array',          // Items ki list honi chahiye
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // 2. Transaction Start (Safety ke liye)
        try {
            return DB::transaction(function () use ($request) {

                $totalAmount = 0;
                $orderItemsData = [];

                // 3. Har item ko check karo aur total calculate karo
                foreach ($request->items as $item) {
                    $product = Product::find($item['product_id']);

                    // Stock check
                    if ($product->stock_quantity < $item['quantity']) {
                        throw new \Exception("Stock not available for product: " . $product->name);
                    }

                    // Total price calculation
                    $totalAmount += $product->price * $item['quantity'];

                    // Stock kam karo
                    $product->decrement('stock_quantity', $item['quantity']);

                    // Data tayar karo OrderItems table ke liye
                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'unit_amount' => $product->price,
                        'total_amount' => $product->price * $item['quantity'],
                    ];
                }

                // 4. Order Table mein entry karo
                $order = Order::create([
                    'user_id' => $request->user()->id, // Login user ki ID
                    'grand_total' => $totalAmount,
                    'payment_method' => 'COD', // Filhal Cash on Delivery
                    'payment_status' => 'pending',
                    'status' => 'new',
                    'shipping_address' => $request->address,
                ]);

                // 5. Order Items Table mein entry karo
                foreach ($orderItemsData as $data) {
                    $data['order_id'] = $order->id;
                    OrderItem::create($data);
                }

                // 6. Success Response
                return response()->json([
                    'status' => true,
                    'message' => 'Order placed successfully!',
                    'order_id' => $order->id
                ], 201);
            });
        } catch (\Exception $e) {
            // Agar koi error aaye (jaise stock nahi hai)
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
