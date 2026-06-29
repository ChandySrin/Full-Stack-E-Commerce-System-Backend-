<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CartController extends Controller
{
    #[OA\Get(
        path: '/api/cart',
        operationId: 'listCart',
        tags: ['Cart'],
        summary: 'Get current user cart',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Cart retrieved successfully'
            ),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $items = $request->user()->cartItems()->with('product.category')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $items,
                'total' => $items->sum(fn ($item) => $item->quantity * $item->product->price),
            ],
        ]);
    }

    #[OA\Post(
        path: '/api/cart',
        operationId: 'addToCart',
        tags: ['Cart'],
        summary: 'Add item to cart',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'quantity', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Product added to cart')
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $item = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $data['product_id'],
        ]);

        $item->quantity = $item->exists
            ? $item->quantity + ($data['quantity'] ?? 1)
            : ($data['quantity'] ?? 1);
        $item->save();

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart.',
            'data' => $item->load('product'),
        ], 201);
    }

    #[OA\Put(
        path: '/api/cart/{cartItem}',
        operationId: 'updateCartItem',
        tags: ['Cart'],
        summary: 'Update quantity of a cart item',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'cartItem', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['quantity'],
                properties: [
                    new OA\Property(property: 'quantity', type: 'integer', example: 3)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Cart item updated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Cart item updated.',
            'data' => $cartItem->load('product'),
        ]);
    }

    #[OA\Delete(
        path: '/api/cart/{cartItem}',
        operationId: 'deleteCartItem',
        tags: ['Cart'],
        summary: 'Remove a cart item',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'cartItem', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cart item removed'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function destroy(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart item removed.',
        ]);
    }

    #[OA\Delete(
        path: '/api/cart',
        operationId: 'clearCart',
        tags: ['Cart'],
        summary: 'Clear cart',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Cart cleared'),
        ]
    )]
    public function clear(Request $request): JsonResponse
    {
        $request->user()->cartItems()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared.',
        ]);
    }
}

