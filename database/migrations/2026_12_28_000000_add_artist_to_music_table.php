<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('music', function (Blueprint $table): void {
            $table->string('artist', 150)->nullable();
            $table->index('artist');
        });
    }

    public function down(): void
    {
        Schema::table('music', function (Blueprint $table): void {
            $table->dropIndex(['artist']);
            $table->dropColumn('artist');
        });
    }
};
