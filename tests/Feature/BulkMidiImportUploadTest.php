<?php

namespace Tests\Feature;

use App\Models\MidiImportItem;
use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BulkMidiImportUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('private');
    }

    public function test_admin_scan_endpoint_returns_json_and_stores_uploaded_midi_for_review(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $midi = 'MThd'.pack('Nnnn', 6, 0, 1, 480).'MTrk'.pack('N', 4)."\x00\xFF\x2F\x00";

        $response = $this->postJson(route('admin.bulk-import.scan'), [
            'midi_files' => [
                UploadedFile::fake()->createWithContent('Song Title - Artist Name.mid', $midi),
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'scanned' => 1,
                'duplicates' => 0,
            ]);

        $item = MidiImportItem::query()->where('admin_id', $admin->id)->firstOrFail();

        $this->assertSame('Song Title', $item->title);
        $this->assertSame('Artist Name', $item->artist_name);
        $this->assertSame('pending', $item->status);
        Storage::disk('private')->assertExists($item->temporary_path);
    }

    public function test_scan_page_explains_that_folder_selection_starts_upload_automatically(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.bulk-import.index'))
            ->assertOk()
            ->assertSee('Files in nested folders are included and upload automatically')
            ->assertSee('upload automatically');
    }
    public function test_file_with_midi_extension_is_retained_as_private_draft_when_standard_header_is_missing(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $response = $this->postJson(route('admin.bulk-import.scan'), [
            'midi_files' => [
                UploadedFile::fake()->createWithContent('Unusual Song.mid', 'This file does not start with a Standard MIDI header.'),
            ],
        ]);

        $response->assertOk()->assertJson([
            'success' => true,
            'scanned' => 1,
            'duplicates' => 0,
        ]);

        $item = MidiImportItem::query()->where('admin_id', $admin->id)->firstOrFail();
        $this->assertSame('pending', $item->status);
        $this->assertStringContainsString('could not be parsed', $item->metadata_evidence);

        $this->post(route('admin.bulk-import.import'), [
            'rights_confirmed' => '1',
            'items' => [
                $item->id => [
                    'selected' => '1',
                    'title' => 'Unusual Song',
                    'artist_name' => '',
                    'language' => 'si',
                ],
            ],
        ])->assertRedirect(route('admin.bulk-import.index'));

        $music = Music::query()->where('title', 'Unusual Song')->firstOrFail();
        $this->assertSame('draft', $music->status);
        $this->assertSame('private', $music->midi_disk);
        $this->assertNull($music->midi_format);
        Storage::disk('private')->assertExists($music->midi_path);
    }

    public function test_import_accepts_all_thirty_rows_rendered_on_the_review_page(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $items = [];
        for ($id = 1; $id <= 30; $id++) {
            $items[$id] = [
                'title' => 'Unselected song '.$id,
                'artist_name' => '',
                'language' => 'si',
            ];
        }

        $this->post(route('admin.bulk-import.import'), [
            'rights_confirmed' => '1',
            'items' => $items,
        ])->assertRedirect(route('admin.bulk-import.index'))
            ->assertSessionHas('success', '0 MIDI file(s) imported as drafts.');
    }

}
