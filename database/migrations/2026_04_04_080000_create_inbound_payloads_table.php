<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inbound_payloads', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('source')->nullable()->index();
            $table->string('event_type')->nullable()->index();
            $table->string('schema_version')->nullable();
            $table->string('content_type')->nullable();
            $table->string('payload_checksum', 64)->index();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestampTz('occurred_at')->nullable()->index();
            $table->json('payload');
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inbound_payloads');
    }
};
