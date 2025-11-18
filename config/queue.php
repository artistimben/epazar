<?php

return [
    'default' => env('QUEUE_CONNECTION', 'redis'),
    
    'connections' => [
        'sync' => [
            'driver' => 'sync',
        ],
        
        'database' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'default',
            'retry_after' => 90,
            'after_commit' => false,
        ],
        
        'redis' => [
            'driver' => 'redis',
            'connection' => 'queue',
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => 90,
            'block_for' => null,
            'after_commit' => false,
        ],
        
        // Image processing queue for async image optimization
        'image-processing' => [
            'driver' => 'redis',
            'connection' => 'queue',
            'queue' => 'image-processing',
            'retry_after' => 300, // 5 minutes for image processing
            'block_for' => null,
            'after_commit' => false,
        ],
        
        // Email notifications queue
        'email' => [
            'driver' => 'redis',
            'connection' => 'queue',
            'queue' => 'email',
            'retry_after' => 60,
            'block_for' => null,
            'after_commit' => false,
        ],
        
        // Push notifications and SMS queue
        'notifications' => [
            'driver' => 'redis',
            'connection' => 'queue',
            'queue' => 'notifications',
            'retry_after' => 60,
            'block_for' => null,
            'after_commit' => false,
        ],
        
        // External API integrations queue
        'integrations' => [
            'driver' => 'redis',
            'connection' => 'queue',
            'queue' => 'integrations',
            'retry_after' => 180, // 3 minutes for API calls
            'block_for' => null,
            'after_commit' => false,
        ],
        
        // Analytics and report generation queue
        'analytics' => [
            'driver' => 'redis',
            'connection' => 'queue',
            'queue' => 'analytics',
            'retry_after' => 600, // 10 minutes for report generation
            'block_for' => null,
            'after_commit' => false,
        ],
        
        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],
    ],
    
    'batching' => [
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'job_batches',
    ],
    
    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database'),
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'failed_jobs',
    ],
];
