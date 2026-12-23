<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_webhook_events', function (Blueprint $table): void {
            $table->id();
            $table->string('provider', 60);
            $table->string('event_id', 120)->unique();
            $table->string('order_reference', 40)->nullable();
            $table->string('event_type', 80);
            $table->json('payload');
            $table->timestamp('processed_at');
            $table->timestamps();

            $table->index('order_reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_events');
    }
};
