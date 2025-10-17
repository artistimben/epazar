<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * API Documentation Controller - API Dokümantasyonu
 * 
 * Features:
 * - API documentation
 * - Endpoint descriptions
 * - Request/Response examples
 * - Authentication guide
 * - Rate limiting info
 * - SDK examples
 */
class ApiDocumentationController extends Controller
{
    /**
     * Display API documentation
     */
    public function index(): View
    {
        $endpoints = $this->getApiEndpoints();
        $authentication = $this->getAuthenticationInfo();
        $rateLimiting = $this->getRateLimitingInfo();
        $sdkExamples = $this->getSdkExamples();

        return view('api.documentation', compact('endpoints', 'authentication', 'rateLimiting', 'sdkExamples'));
    }

    /**
     * Get API endpoints information
     */
    public function getEndpoints(): JsonResponse
    {
        $endpoints = $this->getApiEndpoints();

        return response()->json([
            'success' => true,
            'endpoints' => $endpoints,
        ]);
    }

    /**
     * Get API endpoints data
     */
    private function getApiEndpoints(): array
    {
        return [
            'authentication' => [
                'title' => 'Authentication',
                'description' => 'API authentication endpoints',
                'endpoints' => [
                    [
                        'method' => 'POST',
                        'url' => '/api/auth/login',
                        'description' => 'User login',
                        'parameters' => [
                            'email' => ['type' => 'string', 'required' => true, 'description' => 'User email'],
                            'password' => ['type' => 'string', 'required' => true, 'description' => 'User password'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'user' => 'User object',
                                'token' => 'JWT token',
                            ],
                        ],
                    ],
                    [
                        'method' => 'POST',
                        'url' => '/api/auth/register',
                        'description' => 'User registration',
                        'parameters' => [
                            'name' => ['type' => 'string', 'required' => true, 'description' => 'User name'],
                            'email' => ['type' => 'string', 'required' => true, 'description' => 'User email'],
                            'password' => ['type' => 'string', 'required' => true, 'description' => 'User password'],
                            'password_confirmation' => ['type' => 'string', 'required' => true, 'description' => 'Password confirmation'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'user' => 'User object',
                                'token' => 'JWT token',
                            ],
                        ],
                    ],
                    [
                        'method' => 'POST',
                        'url' => '/api/auth/logout',
                        'description' => 'User logout',
                        'headers' => ['Authorization' => 'Bearer {token}'],
                        'response' => [
                            'success' => true,
                            'message' => 'Successfully logged out',
                        ],
                    ],
                ],
            ],
            'products' => [
                'title' => 'Products',
                'description' => 'Product management endpoints',
                'endpoints' => [
                    [
                        'method' => 'GET',
                        'url' => '/api/products',
                        'description' => 'Get products list',
                        'parameters' => [
                            'page' => ['type' => 'integer', 'required' => false, 'description' => 'Page number'],
                            'per_page' => ['type' => 'integer', 'required' => false, 'description' => 'Items per page'],
                            'search' => ['type' => 'string', 'required' => false, 'description' => 'Search query'],
                            'category_id' => ['type' => 'integer', 'required' => false, 'description' => 'Category ID'],
                            'min_price' => ['type' => 'number', 'required' => false, 'description' => 'Minimum price'],
                            'max_price' => ['type' => 'number', 'required' => false, 'description' => 'Maximum price'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'products' => 'Array of product objects',
                                'pagination' => 'Pagination object',
                            ],
                        ],
                    ],
                    [
                        'method' => 'GET',
                        'url' => '/api/products/{id}',
                        'description' => 'Get single product',
                        'parameters' => [
                            'id' => ['type' => 'integer', 'required' => true, 'description' => 'Product ID'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'product' => 'Product object',
                            ],
                        ],
                    ],
                    [
                        'method' => 'POST',
                        'url' => '/api/products',
                        'description' => 'Create new product',
                        'headers' => ['Authorization' => 'Bearer {token}'],
                        'parameters' => [
                            'name' => ['type' => 'string', 'required' => true, 'description' => 'Product name'],
                            'description' => ['type' => 'string', 'required' => true, 'description' => 'Product description'],
                            'price' => ['type' => 'number', 'required' => true, 'description' => 'Product price'],
                            'category_id' => ['type' => 'integer', 'required' => true, 'description' => 'Category ID'],
                            'stock_quantity' => ['type' => 'integer', 'required' => true, 'description' => 'Stock quantity'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'product' => 'Created product object',
                            ],
                        ],
                    ],
                ],
            ],
            'orders' => [
                'title' => 'Orders',
                'description' => 'Order management endpoints',
                'endpoints' => [
                    [
                        'method' => 'GET',
                        'url' => '/api/orders',
                        'description' => 'Get user orders',
                        'headers' => ['Authorization' => 'Bearer {token}'],
                        'parameters' => [
                            'page' => ['type' => 'integer', 'required' => false, 'description' => 'Page number'],
                            'status' => ['type' => 'string', 'required' => false, 'description' => 'Order status'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'orders' => 'Array of order objects',
                                'pagination' => 'Pagination object',
                            ],
                        ],
                    ],
                    [
                        'method' => 'POST',
                        'url' => '/api/orders',
                        'description' => 'Create new order',
                        'headers' => ['Authorization' => 'Bearer {token}'],
                        'parameters' => [
                            'items' => ['type' => 'array', 'required' => true, 'description' => 'Order items'],
                            'shipping_address' => ['type' => 'string', 'required' => true, 'description' => 'Shipping address'],
                            'payment_method' => ['type' => 'string', 'required' => true, 'description' => 'Payment method'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'order' => 'Created order object',
                            ],
                        ],
                    ],
                ],
            ],
            'payments' => [
                'title' => 'Payments',
                'description' => 'Payment processing endpoints',
                'endpoints' => [
                    [
                        'method' => 'POST',
                        'url' => '/api/payments/process',
                        'description' => 'Process payment',
                        'headers' => ['Authorization' => 'Bearer {token}'],
                        'parameters' => [
                            'order_id' => ['type' => 'integer', 'required' => true, 'description' => 'Order ID'],
                            'payment_method' => ['type' => 'string', 'required' => true, 'description' => 'Payment method'],
                            'amount' => ['type' => 'number', 'required' => true, 'description' => 'Payment amount'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'payment' => 'Payment object',
                                'transaction_id' => 'Transaction ID',
                            ],
                        ],
                    ],
                ],
            ],
            'notifications' => [
                'title' => 'Notifications',
                'description' => 'Notification management endpoints',
                'endpoints' => [
                    [
                        'method' => 'GET',
                        'url' => '/api/notifications',
                        'description' => 'Get user notifications',
                        'headers' => ['Authorization' => 'Bearer {token}'],
                        'parameters' => [
                            'page' => ['type' => 'integer', 'required' => false, 'description' => 'Page number'],
                            'type' => ['type' => 'string', 'required' => false, 'description' => 'Notification type'],
                        ],
                        'response' => [
                            'success' => true,
                            'data' => [
                                'notifications' => 'Array of notification objects',
                                'pagination' => 'Pagination object',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Get authentication information
     */
    private function getAuthenticationInfo(): array
    {
        return [
            'title' => 'Authentication',
            'description' => 'API authentication methods and requirements',
            'methods' => [
                [
                    'name' => 'JWT Token',
                    'description' => 'JSON Web Token authentication',
                    'usage' => 'Include the token in the Authorization header',
                    'example' => 'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...',
                ],
                [
                    'name' => 'API Key',
                    'description' => 'API key authentication',
                    'usage' => 'Include the API key in the X-API-Key header',
                    'example' => 'X-API-Key: your-api-key-here',
                ],
            ],
            'token_lifetime' => '24 hours',
            'refresh_token' => 'Available for extended sessions',
        ];
    }

    /**
     * Get rate limiting information
     */
    private function getRateLimitingInfo(): array
    {
        return [
            'title' => 'Rate Limiting',
            'description' => 'API rate limiting policies and limits',
            'limits' => [
                [
                    'endpoint' => 'Authentication',
                    'limit' => '5 requests per minute',
                    'description' => 'Login and registration endpoints',
                ],
                [
                    'endpoint' => 'General API',
                    'limit' => '100 requests per minute',
                    'description' => 'Most API endpoints',
                ],
                [
                    'endpoint' => 'File Upload',
                    'limit' => '10 requests per minute',
                    'description' => 'File upload endpoints',
                ],
            ],
            'headers' => [
                'X-RateLimit-Limit' => 'Maximum requests allowed',
                'X-RateLimit-Remaining' => 'Remaining requests in current window',
                'X-RateLimit-Reset' => 'Unix timestamp when the rate limit resets',
            ],
        ];
    }

    /**
     * Get SDK examples
     */
    private function getSdkExamples(): array
    {
        return [
            'title' => 'SDK Examples',
            'description' => 'Code examples for different programming languages',
            'languages' => [
                [
                    'name' => 'JavaScript',
                    'description' => 'Node.js and browser examples',
                    'examples' => [
                        [
                            'title' => 'Fetch Products',
                            'code' => 'const response = await fetch(\'/api/products\', {
  headers: {
    \'Authorization\': \'Bearer \' + token,
    \'Content-Type\': \'application/json\'
  }
});
const data = await response.json();',
                        ],
                        [
                            'title' => 'Create Order',
                            'code' => 'const order = await fetch(\'/api/orders\', {
  method: \'POST\',
  headers: {
    \'Authorization\': \'Bearer \' + token,
    \'Content-Type\': \'application/json\'
  },
  body: JSON.stringify({
    items: [{ product_id: 1, quantity: 2 }],
    shipping_address: \'123 Main St\',
    payment_method: \'credit_card\'
  })
});',
                        ],
                    ],
                ],
                [
                    'name' => 'PHP',
                    'description' => 'PHP cURL examples',
                    'examples' => [
                        [
                            'title' => 'Fetch Products',
                            'code' => '$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, \'/api/products\');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    \'Authorization: Bearer \' . $token,
    \'Content-Type: application/json\'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);',
                        ],
                    ],
                ],
                [
                    'name' => 'Python',
                    'description' => 'Python requests examples',
                    'examples' => [
                        [
                            'title' => 'Fetch Products',
                            'code' => 'import requests

headers = {
    \'Authorization\': f\'Bearer {token}\',
    \'Content-Type\': \'application/json\'
}

response = requests.get(\'/api/products\', headers=headers)
data = response.json()',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Get API status
     */
    public function getStatus(): JsonResponse
    {
        $status = [
            'api_version' => '1.0.0',
            'status' => 'operational',
            'uptime' => '99.9%',
            'response_time' => '150ms',
            'last_updated' => now()->toISOString(),
            'endpoints' => [
                'total' => 25,
                'active' => 25,
                'deprecated' => 0,
            ],
        ];

        return response()->json([
            'success' => true,
            'status' => $status,
        ]);
    }

    /**
     * Get API changelog
     */
    public function getChangelog(): JsonResponse
    {
        $changelog = [
            [
                'version' => '1.0.0',
                'date' => '2024-01-01',
                'changes' => [
                    'Initial API release',
                    'Authentication endpoints',
                    'Product management',
                    'Order processing',
                    'Payment integration',
                ],
            ],
            [
                'version' => '1.1.0',
                'date' => '2024-02-01',
                'changes' => [
                    'Added notification system',
                    'Enhanced product search',
                    'Improved error handling',
                    'Added rate limiting',
                ],
            ],
        ];

        return response()->json([
            'success' => true,
            'changelog' => $changelog,
        ]);
    }

    /**
     * Get API error codes
     */
    public function getErrorCodes(): JsonResponse
    {
        $errorCodes = [
            '400' => [
                'name' => 'Bad Request',
                'description' => 'The request was invalid or cannot be served',
                'examples' => [
                    'Missing required parameters',
                    'Invalid parameter format',
                    'Validation errors',
                ],
            ],
            '401' => [
                'name' => 'Unauthorized',
                'description' => 'Authentication is required and has failed or has not been provided',
                'examples' => [
                    'Invalid or missing API key',
                    'Expired JWT token',
                    'Invalid credentials',
                ],
            ],
            '403' => [
                'name' => 'Forbidden',
                'description' => 'The request was valid but the server is refusing action',
                'examples' => [
                    'Insufficient permissions',
                    'Account suspended',
                    'Rate limit exceeded',
                ],
            ],
            '404' => [
                'name' => 'Not Found',
                'description' => 'The requested resource could not be found',
                'examples' => [
                    'Product not found',
                    'User not found',
                    'Order not found',
                ],
            ],
            '422' => [
                'name' => 'Unprocessable Entity',
                'description' => 'The request was well-formed but contains semantic errors',
                'examples' => [
                    'Validation failed',
                    'Business logic errors',
                    'Constraint violations',
                ],
            ],
            '429' => [
                'name' => 'Too Many Requests',
                'description' => 'Rate limit exceeded',
                'examples' => [
                    'Too many requests per minute',
                    'Too many requests per hour',
                    'Too many requests per day',
                ],
            ],
            '500' => [
                'name' => 'Internal Server Error',
                'description' => 'An unexpected error occurred on the server',
                'examples' => [
                    'Database connection error',
                    'Third-party service error',
                    'Unexpected system error',
                ],
            ],
        ];

        return response()->json([
            'success' => true,
            'error_codes' => $errorCodes,
        ]);
    }

    /**
     * Get API testing tools
     */
    public function getTestingTools(): JsonResponse
    {
        $testingTools = [
            'title' => 'API Testing Tools',
            'description' => 'Tools and resources for testing the API',
            'tools' => [
                [
                    'name' => 'Postman Collection',
                    'description' => 'Complete Postman collection with all endpoints',
                    'url' => '/api/postman-collection.json',
                    'format' => 'JSON',
                ],
                [
                    'name' => 'OpenAPI Specification',
                    'description' => 'OpenAPI 3.0 specification file',
                    'url' => '/api/openapi.json',
                    'format' => 'JSON',
                ],
                [
                    'name' => 'API Testing Environment',
                    'description' => 'Sandbox environment for testing',
                    'url' => 'https://api-sandbox.ticaret.com',
                    'format' => 'REST API',
                ],
            ],
            'sample_data' => [
                'test_users' => [
                    'email' => 'test@example.com',
                    'password' => 'password123',
                ],
                'test_products' => [
                    'id' => 1,
                    'name' => 'Test Product',
                    'price' => 99.99,
                ],
            ],
        ];

        return response()->json([
            'success' => true,
            'testing_tools' => $testingTools,
        ]);
    }
}
