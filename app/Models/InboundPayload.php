<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'public_id',
    'source',
    'event_type',
    'schema_version',
    'content_type',
    'payload_checksum',
    'ip_address',
    'user_agent',
    'occurred_at',
    'payload',
    'metadata',
])]
class InboundPayload extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'immutable_datetime',
            'payload' => 'array',
            'metadata' => 'array',
        ];
    }
}
