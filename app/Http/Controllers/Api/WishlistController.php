<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class WishlistController extends Controller
{
    #[OA\Get(
        path: '/api/wishlist',
        operationId: 'listWishlist',
        tags: ['Wishlist'],
        summary: 'Get current user wishlist',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Wishlist retrieved successfully')
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->wishlistItems()->with('product.category')->latest()->get(),
        ]);
    }

    #[OA\Post(
        path: '/api/wishlist',
        operationId: 'addToWishlist',
        tags: ['Wishlist'],
        summary: 'Add item to wishlist',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Product added to wishlist'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $item = Wishlist::firstOrCreate([
            'user_id' => $request->user()->id,
            'product_id' => $data['product_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist.',
            'data' => $item->load('product'),
        ], 201);
    }

    #[OA\Delete(
        path: '/api/wishlist/{wishlist}',
        operationId: 'deleteWishlistItem',
        tags: ['Wishlist'],
        summary: 'Remove item from wishlist',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'wishlist', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product removed from wishlist'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function destroy(Request $request, Wishlist $wishlist): JsonResponse
    {
        abort_unless($wishlist->user_id === $request->user()->id, 403);

        $wishlist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product removed from wishlist.',
        ]);
    }
}

