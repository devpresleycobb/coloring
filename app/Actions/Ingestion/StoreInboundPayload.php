<?php

namespace App\Actions\Ingestion;

use App\Http\Requests\Api\StoreInboundPayloadRequest;
use App\Models\InboundPayload;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Throwable;

class StoreInboundPayload
{
    public function handle(StoreInboundPayloadRequest $request): InboundPayload
    {
        $payload = $request->payload();

        return InboundPayload::query()->create([
            'public_id' => (string) Str::uuid(),
            'source' => $this->resolveSource($request, $payload),
            'event_type' => $this->resolveEventType($request, $payload),
            'schema_version' => $this->resolveSchemaVersion($request, $payload),
            'content_type' => $request->header('Content-Type'),
            'payload_checksum' => hash('sha256', json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'occurred_at' => $this->resolveOccurredAt($request, $payload),
            'payload' => $payload,
            'metadata' => [
                'headers' => array_filter([
                    'content_length' => $request->header('Content-Length'),
                    'x_forwarded_for' => $request->header('X-Forwarded-For'),
                    'x_request_id' => $request->header('X-Request-Id'),
                    'x_amzn_trace_id' => $request->header('X-Amzn-Trace-Id'),
                    'x_source' => $request->header('X-Source'),
                    'x_event_type' => $request->header('X-Event-Type'),
                    'x_occurred_at' => $request->header('X-Occurred-At'),
                    'x_schema_version' => $request->header('X-Schema-Version'),
                ]),
                'request' => [
                    'method' => $request->method(),
                    'path' => $request->path(),
                ],
            ],
        ]);
    }

    /**
     * @param  array<mixed>  $payload
     */
    protected function resolveSource(StoreInboundPayloadRequest $request, array $payload): ?string
    {
        return $this->firstString([
            $request->header('X-Source'),
            Arr::get($payload, 'source'),
            Arr::get($payload, 'producer'),
            Arr::get($payload, 'origin'),
        ]);
    }

    /**
     * @param  array<mixed>  $payload
     */
    protected function resolveEventType(StoreInboundPayloadRequest $request, array $payload): ?string
    {
        return $this->firstString([
            $request->header('X-Event-Type'),
            Arr::get($payload, 'event_type'),
            Arr::get($payload, 'eventType'),
            Arr::get($payload, 'type'),
            Arr::get($payload, 'event'),
            Arr::get($payload, 'name'),
        ]);
    }

    /**
     * @param  array<mixed>  $payload
     */
    protected function resolveSchemaVersion(StoreInboundPayloadRequest $request, array $payload): ?string
    {
        return $this->firstString([
            $request->header('X-Schema-Version'),
            Arr::get($payload, 'schema_version'),
            Arr::get($payload, 'schemaVersion'),
            Arr::get($payload, 'version'),
        ]);
    }

    /**
     * @param  array<mixed>  $payload
     */
    protected function resolveOccurredAt(StoreInboundPayloadRequest $request, array $payload): ?CarbonImmutable
    {
        return $this->parseDateTime(
            $request->header('X-Occurred-At')
            ?? Arr::get($payload, 'occurred_at')
            ?? Arr::get($payload, 'occurredAt')
            ?? Arr::get($payload, 'timestamp')
            ?? Arr::get($payload, 'sent_at'),
        );
    }

    /**
     * @param  array<int, mixed>  $values
     */
    protected function firstString(array $values): ?string
    {
        foreach ($values as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    protected function parseDateTime(mixed $value): ?CarbonImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            if (is_numeric($value)) {
                $timestamp = (int) $value;

                if ($timestamp > 9_999_999_999) {
                    $timestamp = (int) floor($timestamp / 1000);
                }

                return CarbonImmutable::createFromTimestampUTC($timestamp);
            }

            if (is_string($value)) {
                return CarbonImmutable::parse($value);
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }
}
