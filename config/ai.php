<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Provider
    |--------------------------------------------------------------------------
    |
    | Supported: "openai", "mock"
    | Use "mock" for local development without an API key.
    |
    */

    'provider' => env('AI_PROVIDER', 'mock'),

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'embedding_model' => env('OPENAI_EMBEDDING_MODEL', 'text-embedding-3-small'),
        'chat_model' => env('OPENAI_CHAT_MODEL', 'gpt-4o-mini'),
    ],

    'semantic_search' => [
        'min_score' => (float) env('SEMANTIC_SEARCH_MIN_SCORE', 0.3),
        'max_results' => (int) env('SEMANTIC_SEARCH_MAX_RESULTS', 20),
    ],

];
