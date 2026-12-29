<?php

return [
    'cache_store' => env('PORTFOLIO_CACHE_STORE', 'file'),
    'cache_ttl' => (int) env('PORTFOLIO_CACHE_TTL', 600),
];
