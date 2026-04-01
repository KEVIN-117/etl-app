<?php

return [
    'oltp_source_connection' => env('OLTP_SOURCE_CONNECTION', 'mysql'),
    'oltp_target_connection' => env('OLTP_TARGET_CONNECTION', env('OLTP_DB_CONNECTION', 'mysql')),
    'oltp_lookback_minutes' => env('OLTP_LOOKBACK_MINUTES', 60),
    'oltp_batch_size' => env('OLTP_BATCH_SIZE', 1000),
    'oltp_api_cache_ttl_seconds' => env('OLTP_API_CACHE_TTL_SECONDS', 120),
];
