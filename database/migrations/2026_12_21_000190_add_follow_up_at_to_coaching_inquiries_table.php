<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coaching_inquiries', function (Blueprint $table): void {
            $table->date('follow_up_at')->nullable()->after('status');
            $table->index(['follow_up_at', 'status'], 'coaching_follow_up_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('coaching_inquiries', function (Blueprint $table): void {
            $table->dropIndex('coaching_follow_up_status_idx');
            $table->dropColumn('follow_up_at');
        });
    }
};
