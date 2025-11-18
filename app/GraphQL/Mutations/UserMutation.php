<?php

namespace App\GraphQL\Mutations;

use App\Services\Microservices\UserService;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserMutation
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Register a new user
     */
    public function register($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $input = $args['input'];
        
        return $this->userService->register($input);
    }

    /**
     * Login user
     */
    public function login($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $email = $args['email'];
        $password = $args['password'];
        
        $user = $this->userService->authenticate($email, $password);
        
        if (!$user) {
            throw new \Exception('Invalid credentials');
        }

        // Create session and return token
        $session = $this->userService->createSession($user->id);
        
        // In a real implementation, you would generate a JWT token here
        // For now, we'll return the session ID
        return $session->id;
    }

    /**
     * Update user profile
     */
    public function updateProfile($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            throw new \Exception('Authentication required');
        }

        $input = $args['input'];
        
        return $this->userService->updateProfile($user->id, $input);
    }

    /**
     * Change user password
     */
    public function changePassword($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            throw new \Exception('Authentication required');
        }

        $currentPassword = $args['currentPassword'];
        $newPassword = $args['newPassword'];
        
        return $this->userService->changePassword($user->id, $currentPassword, $newPassword);
    }

    /**
     * Add credits to user account
     */
    public function addCredits($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $userId = $args['userId'];
        $amount = $args['amount'];
        $reason = $args['reason'] ?? null;
        
        return $this->userService->addCredits($userId, $amount, $reason);
    }

    /**
     * Deduct credits from user account
     */
    public function deductCredits($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $userId = $args['userId'];
        $amount = $args['amount'];
        $reason = $args['reason'] ?? null;
        
        return $this->userService->deductCredits($userId, $amount, $reason);
    }

    /**
     * Activate elite membership
     */
    public function activateEliteMembership($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $userId = $args['userId'];
        $months = $args['months'] ?? 12;
        
        return $this->userService->activateEliteMembership($userId, $months);
    }
}
