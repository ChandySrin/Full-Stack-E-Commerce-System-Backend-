<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Category',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Electronics'),
        new OA\Property(property: 'status', type: 'boolean', example: true),
    ]
)]
#[OA\Schema(
    schema: 'Product',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Smart Phone'),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 199.99),
        new OA\Property(property: 'status', type: 'boolean', example: true),
        new OA\Property(property: 'category_id', type: 'integer', example: 1),
    ]
)]
#[OA\Schema(
    schema: 'Review',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'rating', type: 'integer', example: 5),
        new OA\Property(property: 'comment', type: 'string', example: 'Great!'),
        new OA\Property(property: 'status', type: 'string', example: 'approved'),
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'product_id', type: 'integer', example: 1),
    ]
)]
class ApiSchemasEcommerce
{
}


