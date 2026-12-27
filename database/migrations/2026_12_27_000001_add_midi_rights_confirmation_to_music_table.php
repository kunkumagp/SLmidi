<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('music', function (Blueprint $table) {
            $table->timestamp('rights_confirmed_at')->nullable()->after('midi_sha256');
            $table->foreignId('rights_confirmed_by')->nullable()->after('rights_confirmed_at')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('music', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rights_confirmed_by');
            $table->dropColumn('rights_confirmed_at');
        });
    }
};
