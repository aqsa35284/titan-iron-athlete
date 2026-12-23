<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lifestyle_posts', function (Blueprint $table): void {
            $table->boolean('is_featured')->default(false)->after('is_published');
        });

        // Default homepage curation: first 2 published lifestyle posts
        $featuredLifestyleIds = DB::table('lifestyle_posts')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(2)
            ->pluck('id');

        if ($featuredLifestyleIds->isNotEmpty()) {
            DB::table('lifestyle_posts')
                ->whereIn('id', $featuredLifestyleIds)
                ->update(['is_featured' => true]);
        }

        // Keep initial homepage store showcase balanced at 6 featured products (out of 12)
        DB::table('products')
            ->whereIn('slug', [
                'competition-cast-iron-kettlebell',
                'calibrated-olympic-bumper-plates',
            ])
            ->update(['is_featured' => false]);
    }

    public function down(): void
    {
        Schema::table('lifestyle_posts', function (Blueprint $table): void {
            $table->dropColumn('is_featured');
        });
    }
};
