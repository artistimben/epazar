<?php

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class UserType extends GraphQLType
{
    protected $attributes = [
        'name' => 'User',
        'description' => 'A user in the system'
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::id()),
                'description' => 'The id of the user'
            ],
            'name' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The name of the user'
            ],
            'email' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The email of the user'
            ],
            'slug' => [
                'type' => Type::string(),
                'description' => 'The slug of the user'
            ],
            'phone' => [
                'type' => Type::string(),
                'description' => 'The phone number of the user'
            ],
            'role' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The role of the user'
            ],
            'is_active' => [
                'type' => Type::nonNull(Type::boolean()),
                'description' => 'Whether the user is active'
            ],
            'email_verified_at' => [
                'type' => Type::string(),
                'description' => 'When the email was verified'
            ],
            'last_login_at' => [
                'type' => Type::string(),
                'description' => 'When the user last logged in'
            ],
            'created_at' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'When the user was created'
            ],
            'updated_at' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'When the user was last updated'
            ],
            'stats' => [
                'type' => \GraphQL::type('UserStats'),
                'description' => 'User statistics',
                'resolve' => function ($root, $args, $context, $info) {
                    // This would be resolved by a field resolver
                    return $root->stats ?? null;
                }
            ],
            'credits' => [
                'type' => \GraphQL::type('UserCredits'),
                'description' => 'User credits information',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->credits ?? null;
                }
            ],
            'elite_membership' => [
                'type' => \GraphQL::type('EliteMembership'),
                'description' => 'Elite membership information',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->elite_membership ?? null;
                }
            ],
            'recent_activity' => [
                'type' => Type::listOf(\GraphQL::type('ActivityLog')),
                'description' => 'Recent user activity',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->recent_activity ?? [];
                }
            ],
            'orders' => [
                'type' => Type::listOf(\GraphQL::type('Order')),
                'description' => 'User orders',
                'resolve' => function ($root, $args, $context, $info) {
                    return $root->orders ?? [];
                }
            ]
        ];
    }
}
