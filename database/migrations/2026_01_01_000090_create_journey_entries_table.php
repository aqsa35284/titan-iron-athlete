<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journey_entries', function (Blueprint $table): void {
            $table->id();
            $table->string('year', 32);
            $table->string('title', 180);
            $table->string('subtitle', 220)->nullable();
            $table->text('body');
            $table->string('milestone_metric', 120)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journey_entries');
    }
};
