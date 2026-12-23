<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lifestyle_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('pillar', 40);
            $table->text('excerpt');
            $table->text('body');
            $table->unsignedTinyInteger('read_time_minutes')->default(4);
            $table->string('image_path', 255)->nullable();
            $table->string('video_url', 255)->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'pillar', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lifestyle_posts');
    }
};
