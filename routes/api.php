<?php

use App\Http\Controllers\Api\InboundPayloadController;
use App\Http\Middleware\EnsureValidIngestionKey;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureValidIngestionKey::class)->group(function () {
    Route::resource('payloads', InboundPayloadController::class)->only(['store']);
});
