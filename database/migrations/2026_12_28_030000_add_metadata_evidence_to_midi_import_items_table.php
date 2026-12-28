<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('midi_import_items', function (Blueprint $table): void {
            $table->text('metadata_evidence')->nullable()->after('recognition_confidence');
        });
    }

    public function down(): void
    {
        Schema::table('midi_import_items', function (Blueprint $table): void {
            $table->dropColumn('metadata_evidence');
        });
    }
};
