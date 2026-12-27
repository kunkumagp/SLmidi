<?php

namespace Tests\Feature;

use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MidiFileLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        app('cache')->flush();
        Storage::fake('private');
        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    private function midiBytes(): string
    {
        return 'MThd'.pack('Nnnn', 6, 0, 1, 96).'MTrk'.pack('N', 4)."\x00\xFF\x2F\x00";
    }

    private function midiUpload(string $name = 'sample.mid', ?string $contents = null): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $contents ?? $this->midiBytes());
    }

    private function createDraftWithFile(string $title = 'Test Song'): Music
    {
        $this->post(route('admin.music.store'), [
            'title' => $title, 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload(), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.index'));

        return Music::query()->where('title', $title)->firstOrFail();
    }

    public function test_valid_midi_upload_is_private_and_records_integrity_and_rights_audit(): void
    {
        $music = $this->createDraftWithFile();

        $this->assertSame('private', $music->midi_disk);
        Storage::disk('private')->assertExists($music->midi_path);
        Storage::disk('public')->assertMissing($music->midi_path);
        $this->assertSame(strlen($this->midiBytes()), $music->midi_size_bytes);
        $this->assertSame(hash('sha256', $this->midiBytes()), $music->midi_sha256);
        $this->assertSame($this->admin->id, $music->rights_confirmed_by);
        $this->assertNotNull($music->rights_confirmed_at);
        $this->assertSame('sample.mid', $music->original_filename);
    }

    public function test_upload_requires_explicit_rights_confirmation(): void
    {
        $this->from(route('admin.music.create'))->post(route('admin.music.store'), [
            'title' => 'No Rights', 'language' => 'en', 'status' => 'draft', 'midi_file' => $this->midiUpload(),
        ])->assertRedirect(route('admin.music.create'))->assertSessionHasErrors('rights_confirmed');
        $this->assertDatabaseMissing('music', ['title' => 'No Rights']);
    }

    public function test_upload_rejects_wrong_extension_and_spoofed_midi_content(): void
    {
        $this->from(route('admin.music.create'))->post(route('admin.music.store'), [
            'title' => 'Wrong Extension', 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload('sample.txt'), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.create'))->assertSessionHasErrors('midi_file');

        $this->from(route('admin.music.create'))->post(route('admin.music.store'), [
            'title' => 'Spoofed File', 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload('fake.mid', 'This is not a MIDI file.'), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.create'))->assertSessionHasErrors('midi_file');
    }

    public function test_upload_rejects_malformed_track_chunks(): void
    {
        $bad = 'MThd'.pack('Nnnn', 6, 0, 1, 96).'MTrk'.pack('N', 500)."\x00\xFF\x2F\x00";
        $this->from(route('admin.music.create'))->post(route('admin.music.store'), [
            'title' => 'Broken Track', 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload('broken.mid', $bad), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.create'))->assertSessionHasErrors('midi_file');
    }

    public function test_upload_enforces_configured_size_limit(): void
    {
        config(['slmidi.midi_max_kilobytes' => 1]);
        $large = $this->midiBytes().str_repeat("\x00", 2048);
        $this->from(route('admin.music.create'))->post(route('admin.music.store'), [
            'title' => 'Large File', 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload('large.mid', $large), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.create'))->assertSessionHasErrors('midi_file');
    }

    public function test_publishing_requires_a_private_file_and_rights_confirmation(): void
    {
        $this->from(route('admin.music.create'))->post(route('admin.music.store'), [
            'title' => 'Publish Too Soon', 'language' => 'en', 'status' => 'published',
        ])->assertRedirect(route('admin.music.create'))->assertSessionHasErrors('status');

        $music = $this->createDraftWithFile('Rights Ready');
        $this->put(route('admin.music.update', $music), [
            'title' => $music->title, 'language' => 'en', 'status' => 'published',
        ])->assertRedirect(route('admin.music.index'));
        $this->assertSame('published', $music->fresh()->status);
        $this->assertNotNull($music->fresh()->published_at);
    }

    public function test_file_upload_and_publication_can_be_done_in_one_action(): void
    {
        $this->post(route('admin.music.store'), [
            'title' => 'Publish Immediately', 'language' => 'si', 'status' => 'published',
            'midi_file' => $this->midiUpload(), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.index'));

        $music = Music::query()->where('title', 'Publish Immediately')->firstOrFail();
        $this->assertSame('published', $music->status);
        $this->assertNotNull($music->rights_confirmed_at);
        Storage::disk('private')->assertExists($music->midi_path);
    }

    public function test_replacing_a_file_requires_a_new_rights_confirmation(): void
    {
        $music = $this->createDraftWithFile();
        $oldPath = $music->midi_path;

        $this->from(route('admin.music.edit', $music))->put(route('admin.music.update', $music), [
            'title' => $music->title, 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload('replacement.mid'),
        ])->assertRedirect(route('admin.music.edit', $music))->assertSessionHasErrors('rights_confirmed');

        Storage::disk('private')->assertExists($oldPath);
        $this->assertSame($oldPath, $music->fresh()->midi_path);
    }

    public function test_successful_replacement_removes_the_old_file_after_commit(): void
    {
        $music = $this->createDraftWithFile();
        $oldPath = $music->midi_path;

        $this->put(route('admin.music.update', $music), [
            'title' => $music->title, 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload('replacement.midi'), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.index'));

        $fresh = $music->fresh();
        $this->assertNotSame($oldPath, $fresh->midi_path);
        Storage::disk('private')->assertMissing($oldPath);
        Storage::disk('private')->assertExists($fresh->midi_path);
        $this->assertSame('replacement.midi', $fresh->original_filename);
        $this->assertSame($this->admin->id, $fresh->rights_confirmed_by);
    }

    public function test_database_update_failure_keeps_the_previous_file_and_metadata(): void
    {
        $music = $this->createDraftWithFile('Keep Old File');
        $oldPath = $music->midi_path;

        Music::saving(function (Music $record) use ($music) {
            if ($record->is($music)) {
                return false;
            }
        });

        $this->from(route('admin.music.edit', $music))->put(route('admin.music.update', $music), [
            'title' => $music->title, 'language' => 'en', 'status' => 'draft',
            'midi_file' => $this->midiUpload('new-file.mid'), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.edit', $music))->assertSessionHasErrors('midi_file');

        Storage::disk('private')->assertExists($oldPath);
        $this->assertSame($oldPath, $music->fresh()->midi_path);
        $this->assertCount(1, Storage::disk('private')->allFiles('music/'.$music->id));
    }

    public function test_file_removal_requires_draft_and_clears_rights_audit(): void
    {
        $music = $this->createDraftWithFile();
        $oldPath = $music->midi_path;

        $this->from(route('admin.music.edit', $music))->put(route('admin.music.update', $music), [
            'title' => $music->title, 'language' => 'en', 'status' => 'published', 'remove_midi' => '1',
        ])->assertRedirect(route('admin.music.edit', $music))->assertSessionHasErrors('remove_midi');

        $this->put(route('admin.music.update', $music), [
            'title' => $music->title, 'language' => 'en', 'status' => 'draft', 'remove_midi' => '1',
        ])->assertRedirect(route('admin.music.index'));

        $fresh = $music->fresh();
        $this->assertNull($fresh->midi_path);
        $this->assertNull($fresh->rights_confirmed_at);
        $this->assertNull($fresh->rights_confirmed_by);
        Storage::disk('private')->assertMissing($oldPath);
    }

    public function test_deleting_music_removes_private_file_and_cascades_download_events(): void
    {
        $music = $this->createDraftWithFile();
        $path = $music->midi_path;
        $music->downloadEvents()->create(['downloaded_at' => now()]);

        $this->delete(route('admin.music.destroy', $music))->assertRedirect(route('admin.music.index'));
        Storage::disk('private')->assertMissing($path);
        $this->assertDatabaseMissing('music', ['id' => $music->id]);
        $this->assertDatabaseMissing('download_events', ['music_id' => $music->id]);
    }

    public function test_file_metadata_rights_and_download_count_are_not_mass_assignable(): void
    {
        $music = new Music([
            'title' => 'Protected', 'language' => 'en', 'status' => 'draft',
            'midi_path' => 'music/1/unsafe.mid', 'midi_size_bytes' => 999,
            'midi_sha256' => str_repeat('a', 64), 'rights_confirmed_at' => now(),
            'rights_confirmed_by' => $this->admin->id, 'download_count' => 50,
        ]);
        $music->forceFill(['slug' => 'protected'])->save();

        $fresh = $music->fresh();
        $this->assertNull($fresh->midi_path);
        $this->assertNull($fresh->rights_confirmed_at);
        $this->assertNull($fresh->rights_confirmed_by);
        $this->assertNull($fresh->midi_size_bytes);
        $this->assertSame(0, $fresh->download_count);
    }

    public function test_public_download_requires_published_rights_confirmed_private_file_and_tracks_event(): void
    {
        $music = $this->createDraftWithFile('Download Song');
        $music->forceFill(['status' => 'published', 'published_at' => now()])->save();
        auth()->logout();

        $response = $this->get(route('music.download', $music->slug));
        $response->assertOk();
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
        $this->assertSame(1, $music->fresh()->download_count);
        $this->assertDatabaseHas('download_events', ['music_id' => $music->id]);
    }

    public function test_public_download_rejects_draft_unconfirmed_and_missing_file(): void
    {
        $music = $this->createDraftWithFile('Private Draft');
        auth()->logout();
        $this->get(route('music.download', $music->slug))->assertNotFound();
        $this->assertSame(0, $music->fresh()->download_count);

        $music->forceFill(['status' => 'published', 'published_at' => now(), 'rights_confirmed_at' => null])->save();
        $this->get(route('music.download', $music->slug))->assertNotFound();

        $music->forceFill(['rights_confirmed_at' => now(), 'rights_confirmed_by' => $this->admin->id])->save();
        Storage::disk('private')->delete($music->midi_path);
        $this->get(route('music.download', $music->slug))->assertNotFound();
        $this->assertSame(0, $music->fresh()->download_count);
    }

    public function test_download_route_enforces_rate_limit(): void
    {
        $music = $this->createDraftWithFile('Rate Limited Song');
        $music->forceFill(['status' => 'published', 'published_at' => now()])->save();
        auth()->logout();

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.45']);
        for ($attempt = 0; $attempt < 30; $attempt++) {
            $this->get(route('music.download', $music->slug))->assertOk();
        }
        $this->get(route('music.download', $music->slug))->assertStatus(429);
    }

    public function test_download_rejects_storage_paths_outside_the_music_directory(): void
    {
        $music = $this->createDraftWithFile('Unsafe Path');
        $music->forceFill(['status' => 'published', 'published_at' => now(), 'midi_path' => '../public/unsafe.mid'])->save();
        auth()->logout();

        $this->get(route('music.download', $music->slug))->assertNotFound();
        $this->assertSame(0, $music->fresh()->download_count);
    }
}
