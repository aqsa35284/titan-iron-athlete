<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('sender_phone', 40)->nullable()->after('payment_reference');
            $table->string('transaction_id', 100)->nullable()->after('sender_phone');
            $table->string('payment_proof_path', 255)->nullable()->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['sender_phone', 'transaction_id', 'payment_proof_path']);
        });
    }
};
