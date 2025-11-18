<?php

namespace App\GraphQL\Queries;

use App\Services\Microservices\UserService;
use App\Services\Microservices\OrderService;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserQuery
{
    protected UserService $userService;
    protected OrderService $orderService;

    public function __construct(UserService $userService, OrderService $orderService)
    {
        $this->userService = $userService;
        $this->orderService = $orderService;
    }

    /**
     * Get current authenticated user
     */
    public function me($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            return null;
        }

        return $this->userService->getDashboardData($user->id)['user'];
    }

    /**
     * Get user by ID
     */
    public function user($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $this->userService->getUserRepository()->findById($args['id']);
        
        if (!$user) {
            throw new \Exception('User not found');
        }

        return $user;
    }

    /**
     * Get users with pagination and filters
     */
    public function users($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $page = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 20;
        $filters = $args['filters'] ?? [];

        $result = $this->userService->searchUsers($filters, $page, $limit);
        
        return $result['users'];
    }

    /**
     * Get user stats
     */
    public function userStats($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $userId = $args['userId'];
        
        return $this->userService->getDashboardData($userId)['stats'];
    }
}
