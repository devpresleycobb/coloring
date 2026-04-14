<?php

namespace App\Http\Controllers\Api;

use App\Actions\Ingestion\StoreInboundPayload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreInboundPayloadRequest;
use Illuminate\Http\JsonResponse;

class InboundPayloadController extends Controller
{
    /**
     * Store a newly received payload.
     */
    public function store(StoreInboundPayloadRequest $request, StoreInboundPayload $storeInboundPayload): JsonResponse
    {
        $inboundPayload = $storeInboundPayload->handle($request);

        return response()->json([
            'data' => [
                'id' => $inboundPayload->public_id,
                'event_type' => $inboundPayload->event_type,
                'source' => $inboundPayload->source,
                'checksum' => $inboundPayload->payload_checksum,
                'stored_at' => $inboundPayload->created_at?->toIso8601String(),
            ],
        ], 201);
    }
}
