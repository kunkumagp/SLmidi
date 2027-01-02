<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('midi_import_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('temporary_path', 500);
            $table->string('original_filename', 255);
            $table->char('sha256', 64);
            $table->string('title', 200)->nullable();
            $table->string('artist_name', 150)->nullable();
            $table->foreignId('matched_artist_id')->nullable()->constrained('artists')->nullOnDelete();
            $table->string('language', 2)->nullable();
            $table->string('recognition_source', 40)->default('filename');
            $table->string('recognition_confidence', 20)->default('low');
            $table->longText('metadata_evidence')->nullable();
            $table->string('status', 24)->default('pending');
            $table->foreignId('music_id')->nullable()->constrained('music')->nullOnDelete();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['admin_id', 'sha256']);
            $table->index(['admin_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('midi_import_items');
    }
};
