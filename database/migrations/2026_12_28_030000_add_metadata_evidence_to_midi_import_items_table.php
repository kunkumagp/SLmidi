<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('midi_import_items', 'metadata_evidence')) {
            return;
        }

        Schema::table('midi_import_items', function (Blueprint $table): void {
            $table->text('metadata_evidence')->nullable()->after('recognition_confidence');
        });
    }

    public function down(): void
    {
        // This column may predate the migration in an existing local database.
        // Keep it during rollback rather than risk dropping pre-existing metadata.
    }
};
