<?php
// config.sample.php
return [
    'openai_api_key' => 'your-api-key-here',
    'openai_api_url' => 'https://api.openai.com/v1/chat/completions',
    'openai_model' => 'gpt-6-luna',
    // How hard reasoning models think before answering: 'none', 'low',
    // 'medium' or 'high'. 'none' keeps scenes fast and cheap.
    'reasoning_effort' => 'none',
    // Only used by older, non-reasoning models (GPT-4 series and earlier).
    'temperature' => 0.7,

   // OpenAI pricing (per 1K tokens), for gpt-6-luna
    'openai_pricing' => [
        'input_per_1k' => 0.0001,   // $0.10 per 1M tokens
        'output_per_1k' => 0.0005   // $0.50 per 1M tokens
    ],
    
    // Rate limiting configuration
    'rate_limits' => [
        'user' => [
            'per_minute' => [
                'max' => 10     // Maximum requests per minute
            ],
            'per_day' => [
                'max' => 40     // Maximum requests per day
            ]
        ],
        'global' => [
            'per_minute' => [
                'max' => 500    // Maximum total requests per minute
            ],
            'per_day' => [
                'max' => 50000  // Maximum total requests per day
            ]
        ]
    ]
];