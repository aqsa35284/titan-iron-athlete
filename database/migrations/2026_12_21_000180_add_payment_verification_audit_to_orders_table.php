<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->timestamp('payment_verified_at')->nullable()->after('payment_proof_path');
            $table->foreignId('payment_verified_by')->nullable()->after('payment_verified_at')->constrained('users')->nullOnDelete();
            $table->string('payment_verification_note', 500)->nullable()->after('payment_verified_by');

            $table->index(['payment_method', 'transaction_id'], 'orders_method_tid_idx');
            $table->index(['payment_status', 'placed_at'], 'orders_payment_status_placed_idx');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex('orders_method_tid_idx');
            $table->dropIndex('orders_payment_status_placed_idx');
            $table->dropConstrainedForeignId('payment_verified_by');
            $table->dropColumn(['payment_verified_at', 'payment_verification_note']);
        });
    }
};
