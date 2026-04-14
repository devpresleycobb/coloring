<?php

return [

    'api_keys' => array_values(array_filter(array_map(
        static fn (string $key): string => trim($key),
        explode(',', (string) env('INGESTION_API_KEYS', 'local-ingestion-key')),
    ))),

    'max_payload_kilobytes' => (int) env('INGESTION_MAX_PAYLOAD_KILOBYTES', 512),

    'firehose' => [
        'enabled' => (bool) env('INGESTION_FIREHOSE_ENABLED', false),
        'delivery_stream' => env('INGESTION_FIREHOSE_DELIVERY_STREAM'),
    ],

];
