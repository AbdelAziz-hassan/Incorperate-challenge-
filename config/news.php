<?php
return [
    'newsapi' => [
        'data_source_id' => 1,
        'base_url' => 'https://newsapi.org/v2',
        'key' => env('NEWSAPI_KEY'),
        'default' => [
            'pageSize' => 50, 
            'language' => 'en',
        ],
    ],
    'guardian' => [
        'data_source_id' => 2,
        'base_url' => 'https://content.guardianapis.com',
        'key' => env('GUARDIAN_KEY'),
        'default' => [
            'page-size' => 50,
            'show-fields' => 'byline,trailText,thumbnail,bodyText',
            'order-by' => 'newest',
        ],
    ],
    'nytimes' => [
        'data_source_id' => 3,
        'base_url' => 'https://api.nytimes.com/svc/search/v2',
        'key' => env('NYTIMES_KEY'),
        'default' => [
            'page' => 0,
        ],
    ],
];