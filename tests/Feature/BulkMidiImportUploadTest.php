<?php

namespace Tests\Feature;

use App\Models\MidiImportItem;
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
            ->assertSee('Retry Upload &amp; Scan');
    }
}
