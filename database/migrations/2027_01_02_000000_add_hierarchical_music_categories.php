<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->restrictOnDelete();
            $table->boolean('is_seeded')->default(false)->after('parent_id');
            $table->index(['parent_id', 'sort_order']);
        });

        if (! Schema::hasColumn('category_music', 'created_at')) {
            Schema::table('category_music', function (Blueprint $table): void {
                $table->timestamps();
            });
        }

        DB::table('music')->select(['id', 'category_id'])->whereNotNull('category_id')->orderBy('id')->chunkById(500, function ($tracks): void {
            foreach ($tracks as $track) {
                DB::table('category_music')->insertOrIgnore([
                    'category_id' => $track->category_id,
                    'music_id' => $track->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        DB::table('category_music')->whereNull('created_at')->update([
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::table('music', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
            $table->dropIndex(['category_id', 'status', 'published_at']);
            $table->dropColumn('category_id');
        });
    }

    public function down(): void
    {
        $hasMultipleAssignments = DB::table('category_music')
            ->select('music_id')
            ->groupBy('music_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasMultipleAssignments) {
            throw new RuntimeException('Cannot roll back hierarchical categories: some music has multiple category assignments. Reassign those tracks before rollback.');
        }

        if (DB::table('categories')->whereNotNull('parent_id')->exists()) {
            throw new RuntimeException('Cannot roll back hierarchical categories: child categories exist. Move children to the root before rollback.');
        }

        Schema::table('music', function (Blueprint $table): void {
            $table->foreignId('category_id')->nullable()->after('id')->constrained('categories')->restrictOnDelete();
            $table->index(['category_id', 'status', 'published_at']);
        });

        DB::table('category_music')->select(['music_id', 'category_id'])->orderBy('music_id')->get()->each(function ($assignment): void {
            DB::table('music')->where('id', $assignment->music_id)->update(['category_id' => $assignment->category_id]);
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropIndex(['parent_id', 'sort_order']);
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'is_seeded']);
        });

        Schema::table('category_music', function (Blueprint $table): void {
            $table->dropTimestamps();
        });
    }
};
