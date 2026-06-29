<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

class CheckoutController extends Controller
{
    #[OA\Post(
        path: '/api/checkout',
        operationId: 'checkout',
        tags: ['Checkout'],
        summary: 'Checkout cart and create order',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['shipping_address', 'payment_method'],
                properties: [
                    new OA\Property(property: 'shipping_address', type: 'string', example: '221B Baker Street'),
                    new OA\Property(property: 'payment_method', type: 'string', example: 'card'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Checkout completed successfully'),
            new OA\Response(response: 422, description: 'Cart empty or product out of stock'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'string', 'max:100'],
        ]);

        $cartItems = $request->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty.',
            ], 422);
        }

        foreach ($cartItems as $item) {
            if (! $item->product || ! $item->product->status || $item->product->stock < $item->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Product {$item->product?->name} is unavailable or out of stock.",
                ], 422);
            }
        }

        $order = DB::transaction(function () use ($request, $data, $cartItems) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'status' => 'pending',
                'total' => $cartItems->sum(fn ($item) => $item->quantity * $item->product->price),
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
            ]);

            foreach ($cartItems as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'subtotal' => $item->quantity * $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $request->user()->cartItems()->delete();

            return $order;
        });

        return response()->json([
            'success' => true,
            'message' => 'Checkout completed successfully.',
            'data' => $order->load('items'),
        ], 201);
    }
}

