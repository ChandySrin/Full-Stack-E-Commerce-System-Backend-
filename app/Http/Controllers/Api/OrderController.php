<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class OrderController extends Controller
{
    #[OA\Get(
        path: '/api/orders',
        operationId: 'listOrders',
        tags: ['Orders'],
        summary: 'List authenticated user orders',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Orders retrieved successfully')
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->orders()->with('items')->latest()->paginate(10),
        ]);
    }

    #[OA\Get(
        path: '/api/orders/{order}',
        operationId: 'getOrder',
        tags: ['Orders'],
        summary: 'Get a specific order',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Order retrieved successfully'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function show(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return response()->json([
            'success' => true,
            'data' => $order->load('items.product'),
        ]);
    }
}

