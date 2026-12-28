<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->index('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });
        Schema::create('lyrics', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('language', 2);
            $table->longText('body');
            $table->string('status')->default('draft')->index();
            $table->index(['status', 'language', 'title']);
            $table->timestamp('rights_confirmed_at')->nullable();
            $table->foreignId('rights_confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        foreach (['artist_music' => ['artist', 'music'], 'category_music' => ['category', 'music'], 'lyric_music' => ['lyric', 'music'], 'artist_lyric' => ['artist', 'lyric']] as $name => $pair) {
            Schema::create($name, function (Blueprint $table) use ($pair) {
                foreach ($pair as $entity) {
                    $table->foreignId($entity.'_id')->constrained($entity === 'music' ? 'music' : Str::plural($entity))->cascadeOnDelete();
                }
                $table->primary([$pair[0].'_id', $pair[1].'_id']);
                $table->index($pair[1].'_id');
            });
        }
        Schema::table('music', function (Blueprint $table) {
            $table->timestamp('midi_uploaded_at')->nullable();
            $table->string('musical_key', 32)->nullable();
            $table->string('parsed_musical_key', 32)->nullable();
            $table->string('parsed_musical_mode', 32)->nullable();
            $table->string('musical_mode', 32)->nullable();
            $table->decimal('bpm', 10, 3)->nullable();
            $table->json('tempo_changes')->nullable();
            $table->json('parsed_tempo_changes')->nullable();
            $table->decimal('parsed_bpm', 10, 3)->nullable();
            $table->decimal('parsed_duration_seconds', 14, 3)->nullable();
            $table->string('parsed_time_signature', 32)->nullable();
            $table->decimal('duration_seconds', 14, 3)->nullable();
            $table->string('time_signature', 32)->nullable();
            foreach (['midi_format', 'track_count', 'channel_count', 'note_count', 'ticks_per_quarter_note'] as $column) {
                $table->unsignedInteger($column)->nullable();
            }
        });
        DB::table('music')->orderBy('id')->chunkById(200, function ($songs) {
            foreach ($songs as $song) {
                if ($song->category_id !== null) {
                    DB::table('category_music')->insertOrIgnore(['category_id' => $song->category_id, 'music_id' => $song->id]);
                }
                $name = trim((string) $song->artist);
                if ($name === '') {
                    continue;
                }
                $artist = DB::table('artists')->where('name', $name)->first();
                $id = $artist?->id ?? DB::table('artists')->insertGetId([
                    'name' => $name,
                    'slug' => Str::limit(Str::slug($name), 180, '').'-'.Str::uuid(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('artist_music')->insertOrIgnore(['artist_id' => $id, 'music_id' => $song->id]);
            }
        });
    }

    public function down(): void
    {
        foreach (['artist_lyric', 'lyric_music', 'category_music', 'artist_music', 'lyrics', 'artists'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('music', function (Blueprint $table) {
            $table->dropColumn(['midi_uploaded_at', 'musical_key', 'parsed_musical_key', 'parsed_musical_mode', 'musical_mode', 'bpm', 'tempo_changes', 'parsed_tempo_changes', 'parsed_bpm', 'parsed_duration_seconds', 'parsed_time_signature', 'duration_seconds', 'time_signature', 'midi_format', 'track_count', 'channel_count', 'note_count', 'ticks_per_quarter_note']);
        });
    }
};
