<?php

use App\Models\InboundPayload;

test('it stores a json payload with request metadata', function () {
    config()->set('ingestion.api_keys', ['test-ingestion-key']);

    $response = $this
        ->withHeaders([
            'X-Ingestion-Key' => 'test-ingestion-key',
            'X-Source' => 'tracking-sdk',
            'X-Request-Id' => 'req-123',
        ])
        ->postJson('/api/payloads', [
            'type' => 'click',
            'schema_version' => 'v1',
            'campaign_id' => 'cmp_123',
            'occurred_at' => '2026-04-04T10:00:00Z',
            'properties' => [
                'placement' => 'hero',
            ],
        ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.event_type', 'click')
        ->assertJsonPath('data.source', 'tracking-sdk');

    $payload = InboundPayload::query()->sole();

    expect($payload->event_type)->toBe('click')
        ->and($payload->source)->toBe('tracking-sdk')
        ->and($payload->schema_version)->toBe('v1')
        ->and($payload->payload)->toMatchArray([
            'type' => 'click',
            'schema_version' => 'v1',
            'campaign_id' => 'cmp_123',
            'occurred_at' => '2026-04-04T10:00:00Z',
            'properties' => [
                'placement' => 'hero',
            ],
        ])
        ->and($payload->metadata['headers']['x_request_id'])->toBe('req-123')
        ->and($payload->metadata['headers']['x_source'])->toBe('tracking-sdk')
        ->and($payload->metadata['request'])->toBe([
            'method' => 'POST',
            'path' => 'api/payloads',
        ]);
});

test('it rejects requests without a valid ingestion key', function () {
    config()->set('ingestion.api_keys', ['test-ingestion-key']);

    $response = $this->postJson('/api/payloads', [
        'type' => 'click',
    ]);

    $response
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated. Provide a valid ingestion key.');

    expect(InboundPayload::query()->count())->toBe(0);
});

test('it accepts top level json arrays', function () {
    config()->set('ingestion.api_keys', ['test-ingestion-key']);

    $response = $this
        ->withHeader('X-Ingestion-Key', 'test-ingestion-key')
        ->postJson('/api/payloads', [
            [
                'type' => 'click',
                'campaign_id' => 'cmp_123',
            ],
            [
                'type' => 'impression',
                'campaign_id' => 'cmp_123',
            ],
        ]);

    $response->assertCreated();

    $payload = InboundPayload::query()->sole();

    expect($payload->event_type)->toBeNull()
        ->and($payload->payload)->toBe([
            [
                'type' => 'click',
                'campaign_id' => 'cmp_123',
            ],
            [
                'type' => 'impression',
                'campaign_id' => 'cmp_123',
            ],
        ]);
});

test('it rejects non json requests', function () {
    config()->set('ingestion.api_keys', ['test-ingestion-key']);

    $response = $this
        ->withHeader('X-Ingestion-Key', 'test-ingestion-key')
        ->post('/api/payloads', [
            'type' => 'click',
        ]);

    $response->assertUnprocessable();

    expect(InboundPayload::query()->count())->toBe(0);
});
