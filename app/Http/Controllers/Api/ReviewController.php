<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ReviewController extends Controller
{
    #[OA\Get(
        path: '/api/products/{product}/reviews',
        operationId: 'listProductReviews',
        tags: ['Reviews'],
        summary: 'List reviews for a product',
        parameters: [
            new OA\Parameter(
                name: 'product',
                in: 'path',
                required: true,
                description: 'Product id',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Reviews retrieved successfully',
            ),
        ]
    )]
    public function index(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $product->reviews()->with('user')->latest()->paginate(10),
        ]);
    }

    #[OA\Post(
        path: '/api/products/{product}/reviews',
        operationId: 'storeProductReview',
        tags: ['Reviews'],
        summary: 'Create or update a review for a product',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'product',
                in: 'path',
                required: true,
                description: 'Product id',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['rating'],
                properties: [
                    new OA\Property(property: 'rating', type: 'integer', example: 5),
                    new OA\Property(property: 'comment', type: 'string', example: 'Great product'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Review saved successfully'),
            new OA\Response(response: 404, description: 'Product not found'),
        ]
    )]
    public function store(Request $request, Product $product): JsonResponse
    {
        abort_unless($product->status, 404);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ],
            $data + ['status' => 'approved'],
        );

        return response()->json([
            'success' => true,
            'message' => 'Review saved successfully.',
            'data' => $review->load('user'),
        ], 201);
    }

    #[OA\Delete(
        path: '/api/reviews/{review}',
        operationId: 'deleteReview',
        tags: ['Reviews'],
        summary: 'Delete a review',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'review',
                in: 'path',
                required: true,
                description: 'Review id',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Review deleted successfully'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function destroy(Request $request, Review $review): JsonResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully.',
        ]);
    }
}

