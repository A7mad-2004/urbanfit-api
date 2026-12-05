<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Recommendation Algorithm
    |--------------------------------------------------------------------------
    */
    'default' => env('RECOMMENDATION_DEFAULT', 'hybrid'),

    /*
    |--------------------------------------------------------------------------
    | Enabled Algorithms
    |--------------------------------------------------------------------------
    */
    'algorithms' => [
       'popular' => [
            'enabled' => true,
            'weights' => [
                'viewed'            => 1.0,
                'purchased'         => 2.0,
                'liked'             => 1.5,
                'favorited'         => 1.2,
                'downloaded'        => 1.8,
                'shared'            => 1.3,
                'rated'             => 2.0,
                'clicked'           => 1.0,
                'added_to_cart'     => 1.5,
                'removed_from_cart' => 0.5,
                'searched'          => 1.2,
                'wishlist'          => 1.8,
            ],
        ],
        'trending' => [
            'enabled' => true,
            'decay' => 0.9,
            'windows' => ['hour' => 1, 'day' => 24, 'week' => 168, 'month' => 720],
            'default_window' => 'week',
        ],
        'related' => [
            'enabled' => true,
            'weights' => [
                'categories' => 1.0,
                'tags' => 1.2,
                'attributes' => 0.8,
                'metadata' => 0.6,
                'keywords' => 1.1,
            ],
        ],
        'content' => [
            'enabled' => true,
            'fields' => ['title', 'description', 'category', 'tags', 'metadata'],
            'similarity_threshold' => 0.3,
            'weight_title' => 2.0,
            'weight_description' => 1.5,
            'weight_category' => 1.0,
            'weight_tags' => 1.2,
            'weight_metadata' => 0.8,
        ],
        'collaborative' => [
            'enabled' => true,
            'similarity_threshold' => 0.2,
        ],
        'item_based' => [
            'enabled' => true,
        ],
        'personalized' => [
            'enabled' => true,
            'history_weight' => 0.6,
            'preferences_weight' => 0.4,
        ],
        'recently_viewed' => [
            'enabled' => true,
            'guest_driver' => 'session',
            'max_items' => 20,
        ],
        'similar' => [
            'enabled' => true,
        ],
        'random' => [
            'enabled' => true,
            'avoid_repeat' => true,
        ],
        'hybrid' => [
            'enabled' => true,
            'mix' => [
                'popular' => 0.3,
                'trending' => 0.2,
                'content' => 0.3,
                'collaborative' => 0.2,
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'driver' => env('RECOMMENDATION_CACHE_DRIVER', 'redis'),
        'ttl' => env('RECOMMENDATION_CACHE_TTL', 3600), // seconds
        'tags' => ['recommendations'],
        'prefix' => 'rec_',
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Settings
    |--------------------------------------------------------------------------
    */
    'queue' => [
        'enabled' => env('RECOMMENDATION_QUEUE_ENABLED', true),
        'connection' => env('RECOMMENDATION_QUEUE_CONNECTION', 'redis'),
        'queue_name' => 'recommendations',
    ],

    /*
    |--------------------------------------------------------------------------
    | Database Tables
    |--------------------------------------------------------------------------
    */
    'tables' => [
        'interactions' => 'recommendation_interactions',
        'scores' => 'recommendation_scores',
        'cache' => 'recommendation_cache',
        'settings' => 'recommendation_settings',
        'models' => 'recommendation_models',
        'algorithm_results' => 'recommendation_algorithm_results',
    ],

    /*
    |--------------------------------------------------------------------------
    | Similarity Threshold
    |--------------------------------------------------------------------------
    */
    'similarity_threshold' => 0.5,

    /*
    |--------------------------------------------------------------------------
    | Trending Decay Factor
    |--------------------------------------------------------------------------
    */
    'trending_decay' => 0.9,

    /*
    |--------------------------------------------------------------------------
    | Maximum Recommendations Per Request
    |--------------------------------------------------------------------------
    */
    'max_recommendations' => 50,

    /*
    |--------------------------------------------------------------------------
    | Default Limit
    |--------------------------------------------------------------------------
    */
    'default_limit' => 10,

    /*
    |--------------------------------------------------------------------------
    | Supported Interactions
    |--------------------------------------------------------------------------
    */
    'interactions' => [
        'viewed',
        'purchased',
        'liked',
        'rated',
        'downloaded',
        'favorited',
        'shared',
        'clicked',
        'added_to_cart',
        'removed_from_cart',
        'searched',
        'wishlist',
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'enabled' => env('RECOMMENDATION_LOGGING', true),
        'channel' => env('RECOMMENDATION_LOG_CHANNEL', 'stack'),
    ],
];