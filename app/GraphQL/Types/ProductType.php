<?php

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class ProductType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Product',
        'description' => 'A product in the system'
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::id()),
                'description' => 'The id of the product'
            ],
            'name' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The name of the product'
            ],
            'slug' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The slug of the product'
            ],
            'description' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The description of the product'
            ],
            'short_description' => [
                'type' => Type::string(),
                'description' => 'The short description of the product'
            ],
            'price' => [
                'type' => Type::nonNull(Type::float()),
                'description' => 'The price of the product'
            ],
            'compare_price' => [
                'type' => Type::float(),
                'description' => 'The compare price of the product'
            ],
            'sku' => [
                'type' => Type::string(),
                'description' => 'The SKU of the product'
            ],
            'barcode' => [
                'type' => Type::string(),
                'description' => 'The barcode of the product'
            ],
            'vendor_id' => [
                'type' => Type::nonNull(Type::id()),
                'description' => 'The vendor id of the product'
            ],
            'category_id' => [
                'type' => Type::nonNull(Type::id()),
                'description' => 'The category id of the product'
            ],
            'is_active' => [
                'type' => Type::nonNull(Type::boolean()),
                'description' => 'Whether the product is active'
            ],
            'is_featured' => [
                'type' => Type::nonNull(Type::boolean()),
                'description' => 'Whether the product is featured'
            ],
            'stock_quantity' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The stock quantity of the product'
            ],
            'total_sales' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The total sales of the product'
            ],
            'view_count' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The view count of the product'
            ],
            'weight' => [
                'type' => Type::float(),
                'description' => 'The weight of the product'
            ],
            'dimensions' => [
                'type' => Type::string(),
                'description' => 'The dimensions of the product'
            ],
            'tags' => [
                'type' => Type::string(),
                'description' => 'The tags of the product'
            ],
            'meta_title' => [
                'type' => Type::string(),
                'description' => 'The meta title of the product'
            ],
            'meta_description' => [
                'type' => Type::string(),
                'description' => 'The meta description of the product'
            ],
            'main_image' => [
                'type' => Type::string(),
                'description' => 'The main image of the product'
            ],
            'gallery_images' => [
                'type' => Type::listOf(Type::string()),
                'description' => 'The gallery images of the product'
            ],
            'created_at' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'When the product was created'
            ],
            'updated_at' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'When the product was last updated'
            ],
            'vendor' => [
                'type' => \GraphQL::type('User'),
                'description' => 'The vendor of the product',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->vendor ?? null;
                }
            ],
            'category' => [
                'type' => \GraphQL::type('Category'),
                'description' => 'The category of the product',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->category ?? null;
                }
            ],
            'variants' => [
                'type' => Type::listOf(\GraphQL::type('ProductVariant')),
                'description' => 'The variants of the product',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->variants ?? [];
                }
            ],
            'attributes' => [
                'type' => Type::listOf(\GraphQL::type('ProductAttribute')),
                'description' => 'The attributes of the product',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->attributes ?? [];
                }
            ],
            'reviews' => [
                'type' => Type::listOf(\GraphQL::type('Review')),
                'description' => 'The reviews of the product',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->reviews ?? [];
                }
            ],
            'related_products' => [
                'type' => Type::listOf(\GraphQL::type('Product')),
                'description' => 'Related products',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->related_products ?? [];
                }
            ],
            'stats' => [
                'type' => \GraphQL::type('ProductStats'),
                'description' => 'Product statistics',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->stats ?? null;
                }
            ],
            'is_in_stock' => [
                'type' => Type::nonNull(Type::boolean()),
                'description' => 'Whether the product is in stock',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->stock_quantity > 0;
                }
            ],
            'discount_percentage' => [
                'type' => Type::float(),
                'description' => 'The discount percentage',
                'resolve' => function ($root, $args, $context, $info) {
                    if ($root->compare_price && $root->compare_price > $root->price) {
                        return round((($root->compare_price - $root->price) / $root->compare_price) * 100, 2);
                    }
                    return 0;
                }
            ],
            'final_price' => [
                'type' => Type::nonNull(Type::float()),
                'description' => 'The final price after discounts',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->price;
                }
            ]
        ];
    }
}
