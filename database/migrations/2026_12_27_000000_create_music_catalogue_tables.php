<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->string('name_si', 150)->nullable();
            $table->string('name_en', 150)->nullable();
            $table->string('name_hi', 150)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('music', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->char('language', 2);
            $table->text('description')->nullable();
            $table->string('status', 20)->default('draft');
            $table->string('midi_disk', 50)->default('private');
            $table->string('midi_path', 500)->nullable();
            $table->string('original_filename')->nullable();
            $table->unsignedBigInteger('midi_size_bytes')->nullable();
            $table->char('midi_sha256', 64)->nullable();
            $table->unsignedBigInteger('download_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['language', 'status', 'published_at']);
            $table->index(['category_id', 'status', 'published_at']);
            $table->index(['status', 'published_at']);
            $table->index(['status', 'download_count']);
        });

        Schema::create('download_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_id')->constrained('music')->cascadeOnDelete();
            $table->timestamp('downloaded_at')->useCurrent();
            $table->timestamps();
            $table->index(['music_id', 'downloaded_at']);
            $table->index('downloaded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_events');
        Schema::dropIfExists('music');
        Schema::dropIfExists('categories');
    }
};
