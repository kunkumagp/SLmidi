<?php

namespace Tests\Feature;

use App\Models\Artist;
use App\Models\Category;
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
                    'artist_id' => '',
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

    public function test_review_page_offers_bulk_and_individual_language_and_existing_artist_selectors(): void
    {
        $artist = Artist::query()->create([
            'name' => 'Test Artist',
            'slug' => 'test-artist',
        ]);
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.bulk-import.index'))
            ->assertOk()
            ->assertSee('Apply language to all pending rows')
            ->assertSee('Apply artist to all pending rows')
            ->assertSee('data-language-select')
            ->assertSee('data-artist-select')
            ->assertSee('Test Artist')
            ->assertDontSee('name="items[1][artist_name]"');
    }

    public function test_import_uses_only_an_existing_artist_selected_from_the_artist_list(): void
    {
        $admin = User::factory()->admin()->create();
        $artist = Artist::query()->create([
            'name' => 'Existing Artist',
            'slug' => 'existing-artist',
        ]);
        $this->actingAs($admin);

        $midi = 'MThd'.pack('Nnnn', 6, 0, 1, 480).'MTrk'.pack('N', 4)."\x00\xFF\x2F\x00";
        $this->postJson(route('admin.bulk-import.scan'), [
            'midi_files' => [
                UploadedFile::fake()->createWithContent('Selected Song.mid', $midi),
            ],
        ])->assertOk();

        $item = MidiImportItem::query()->where('admin_id', $admin->id)->firstOrFail();

        $this->post(route('admin.bulk-import.import'), [
            'rights_confirmed' => '1',
            'items' => [
                $item->id => [
                    'selected' => '1',
                    'title' => 'Selected Song',
                    'artist_id' => (string) $artist->id,
                    'language' => 'en',
                ],
            ],
        ])->assertRedirect(route('admin.bulk-import.index'))
            ->assertSessionHas('success', '1 MIDI file(s) imported as drafts.');

        $music = Music::query()->where('title', 'Selected Song')->firstOrFail();
        $this->assertSame('Existing Artist', $music->artist);
        $this->assertTrue($music->artists()->whereKey($artist->id)->exists());
        $this->assertSame('en', $music->language);
        $this->assertSame('imported', $item->fresh()->status);
        $this->assertSame(1, Artist::query()->count());
    }

    public function test_bulk_import_applies_shared_categories_and_per_track_overrides(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $shared = Category::create(['name' => 'Shared genre', 'slug' => 'shared-genre']);
        $override = Category::create(['name' => 'Track override', 'slug' => 'track-override']);
        $bytes = 'MThd'.pack('Nnnn', 6, 0, 1, 96).'MTrk'.pack('N', 4)."\x00\xFF\x2F\x00";
        $this->postJson(route('admin.bulk-import.scan'), ['midi_files' => [
            UploadedFile::fake()->createWithContent('First.mid', $bytes),
            UploadedFile::fake()->createWithContent('Second.mid', $bytes.'different'),
        ]])->assertOk();
        $items = MidiImportItem::where('admin_id', $admin->id)->orderBy('id')->get();

        $this->post(route('admin.bulk-import.import'), [
            'rights_confirmed' => '1',
            'default_category_ids' => [$shared->id],
            'items' => [
                $items[0]->id => ['selected' => '1', 'title' => 'First imported', 'language' => 'si', 'categories_present' => '1', 'category_ids' => [$override->id]],
                $items[1]->id => ['selected' => '1', 'title' => 'Second imported', 'language' => 'en'],
            ],
        ])->assertRedirect(route('admin.bulk-import.index'));

        $first = Music::where('title', 'First imported')->firstOrFail();
        $second = Music::where('title', 'Second imported')->firstOrFail();
        $this->assertSame([$override->id], $first->categories()->pluck('categories.id')->all());
        $this->assertSame([$shared->id], $second->categories()->pluck('categories.id')->all());
    }

    public function test_selected_import_row_requires_a_language_but_unselected_rows_may_be_blank(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $response = $this->from(route('admin.bulk-import.index'))->post(route('admin.bulk-import.import'), [
            'rights_confirmed' => '1',
            'items' => [
                '878' => [
                    'selected' => '1',
                    'title' => 'Song without language',
                    'artist_id' => '',
                    'language' => '',
                ],
                '879' => [
                    'title' => 'Unselected song',
                    'artist_id' => '',
                    'language' => '',
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.bulk-import.index'))
            ->assertSessionHasErrors(['878.language']);
    }
}
