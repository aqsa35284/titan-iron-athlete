<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180);
            $table->string('event_name', 180);
            $table->unsignedSmallInteger('year');
            $table->string('placement', 80);
            $table->string('category', 100);
            $table->text('description')->nullable();
            $table->string('evidence_note', 255)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_verified', 'is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
