<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name', 150);
            $table->string('customer_email', 190);
            $table->string('customer_phone', 40);
            $table->text('shipping_address');
            $table->string('shipping_city', 120);
            $table->string('shipping_postal_code', 32);
            $table->string('shipping_country', 80);
            $table->string('currency', 8)->default('USD');
            $table->unsignedInteger('subtotal_cents');
            $table->unsignedInteger('shipping_cents');
            $table->unsignedInteger('tax_cents');
            $table->unsignedInteger('total_cents');
            $table->string('payment_method', 40);
            $table->string('payment_status', 40)->default('pending');
            $table->string('payment_reference', 120)->nullable();
            $table->string('order_status', 40)->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('placed_at');
            $table->timestamps();

            $table->index(['user_id', 'placed_at']);
            $table->index(['order_status', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
