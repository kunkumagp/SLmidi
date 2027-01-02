<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMusicManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->actingAs(User::factory()->admin()->create());
    }

    private function makeMusic(array $attributes): Music
    {
        $music = new Music($attributes);
        $trusted = array_intersect_key($attributes, array_flip(['slug', 'midi_disk', 'midi_path', 'midi_size_bytes', 'midi_sha256', 'download_count', 'published_at', 'rights_confirmed_at', 'rights_confirmed_by']));
        $music->forceFill($trusted)->save();

        return $music;
    }

    public function test_admin_can_view_music_list_and_create_a_draft_record(): void
    {
        $category = Category::create(['name' => 'Pop Music', 'slug' => 'pop-music', 'sort_order' => 0, 'is_active' => true]);

        $this->get(route('admin.music.index'))->assertOk()->assertSee('Music');
        $this->post(route('admin.music.store'), [
            'title' => 'Summer Night',
            'category_ids' => [$category->id],
            'language' => 'en',
            'description' => 'A sample catalogue description.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.music.index'));

        $this->assertDatabaseHas('music', [
            'title' => 'Summer Night',
            'slug' => 'summer-night',
            'language' => 'en',
            'status' => 'draft',
            'published_at' => null,
        ]);
        $this->assertDatabaseHas('category_music', ['music_id' => Music::where('title', 'Summer Night')->value('id'), 'category_id' => $category->id]);
    }

    public function test_music_form_uses_searchable_multi_category_selection(): void
    {
        $parent = Category::create(['name' => 'Sri Lankan', 'slug' => 'sri-lankan']);
        $category = Category::create(['name' => 'Baila', 'slug' => 'baila', 'parent_id' => $parent->id]);

        $this->get(route('admin.music.create'))
            ->assertOk()
            ->assertSee('data-category-search', false)
            ->assertSee('Sri Lankan / Baila')
            ->assertSee('name="category_ids[]"', false)
            ->assertDontSee('name="category_id"', false);
    }

    public function test_admin_can_create_an_active_public_record_without_a_midi_file(): void
    {
        $this->post(route('admin.music.store'), [
            'title' => 'Active Public Track',
            'language' => 'si',
            'status' => 'active',
        ])->assertRedirect(route('admin.music.index'));

        $this->assertDatabaseHas('music', [
            'title' => 'Active Public Track',
            'status' => 'active',
            'midi_path' => null,
        ]);
    }

    public function test_admin_can_save_optional_artist_metadata(): void
    {
        $this->post(route('admin.music.store'), [
            'title' => 'Artist Attribution Track',
            'artist' => 'Nila Perera',
            'language' => 'si',
            'status' => 'draft',
        ])->assertRedirect(route('admin.music.index'));

        $this->assertDatabaseHas('music', [
            'title' => 'Artist Attribution Track',
            'artist' => 'Nila Perera',
            'status' => 'draft',
        ]);
    }

    public function test_music_slug_is_unique_and_regenerated_when_title_changes(): void
    {
        $payload = ['title' => 'Summer Night', 'language' => 'en', 'status' => 'draft'];

        $this->post(route('admin.music.store'), $payload);
        $this->post(route('admin.music.store'), $payload);

        $this->assertDatabaseHas('music', ['slug' => 'summer-night']);
        $this->assertDatabaseHas('music', ['slug' => 'summer-night-1']);

        $music = Music::where('slug', 'summer-night')->firstOrFail();
        $this->put(route('admin.music.update', $music), ['title' => 'Winter Day', 'language' => 'si', 'status' => 'draft'])
            ->assertRedirect(route('admin.music.index'));

        $this->assertDatabaseHas('music', ['id' => $music->id, 'slug' => 'winter-day', 'language' => 'si']);
    }

    public function test_music_validation_rejects_unknown_language_and_category(): void
    {
        $this->from(route('admin.music.create'))
            ->post(route('admin.music.store'), [
                'title' => 'Invalid Entry',
                'category_ids' => [99999],
                'language' => 'fr',
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.music.create'))
            ->assertSessionHasErrors(['category_ids.0', 'language']);
    }

    public function test_music_cannot_be_published_before_an_authorized_midi_file_is_uploaded(): void
    {
        $this->from(route('admin.music.create'))
            ->post(route('admin.music.store'), [
                'title' => 'Not Ready',
                'language' => 'en',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.music.create'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('music', ['title' => 'Not Ready']);
    }

    public function test_existing_music_can_be_published_only_when_its_private_file_exists(): void
    {
        Storage::fake('private');

        $music = $this->makeMusic([
            'title' => 'Ready Track',
            'slug' => 'ready-track',
            'language' => 'en',
            'status' => 'draft',
        ]);
        $path = 'music/'.$music->id.'/sample.mid';
        Storage::disk('private')->put($path, 'synthetic test fixture');
        $music->forceFill([
            'midi_disk' => 'private',
            'midi_path' => $path,
            'rights_confirmed_at' => now(),
            'rights_confirmed_by' => auth()->id(),
        ])->save();

        $this->put(route('admin.music.update', $music), [
            'title' => 'Ready Track',
            'language' => 'en',
            'status' => 'published',
        ])->assertRedirect(route('admin.music.index'));

        $this->assertDatabaseHas('music', ['id' => $music->id, 'status' => 'published']);
        $this->assertNotNull($music->fresh()->published_at);
    }

    public function test_public_disk_file_is_not_accepted_for_publishing(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('midi/public.mid', 'synthetic test fixture');

        $music = $this->makeMusic([
            'title' => 'Public File Track',
            'slug' => 'public-file-track',
            'language' => 'en',
            'status' => 'draft',
            'midi_disk' => 'public',
            'midi_path' => 'midi/public.mid',
        ]);

        $this->from(route('admin.music.edit', $music))
            ->put(route('admin.music.update', $music), [
                'title' => 'Public File Track',
                'language' => 'en',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.music.edit', $music))
            ->assertSessionHasErrors('status');
    }

    public function test_mass_assignment_cannot_set_private_file_metadata_or_download_count(): void
    {
        $music = new Music([
            'title' => 'Protected Metadata',
            'language' => 'en',
            'status' => 'draft',
            'midi_path' => 'public/unsafe.mid',
            'download_count' => 900,
        ]);
        $music->forceFill(['slug' => 'protected-metadata'])->save();

        $this->assertNull($music->fresh()->midi_path);
        $this->assertSame(0, $music->fresh()->download_count);
    }

    public function test_admin_can_delete_a_music_record(): void
    {
        $music = $this->makeMusic(['title' => 'Delete Me', 'slug' => 'delete-me', 'language' => 'hi', 'status' => 'draft']);

        $this->delete(route('admin.music.destroy', $music))
            ->assertRedirect(route('admin.music.index'));

        $this->assertDatabaseMissing('music', ['id' => $music->id]);
    }

    public function test_cancelled_metadata_save_is_reported_as_an_update_failure(): void
    {
        $music = $this->makeMusic([
            'title' => 'Original Metadata',
            'slug' => 'original-metadata',
            'language' => 'en',
            'status' => 'draft',
        ]);

        Music::saving(function (Music $record) use ($music) {
            if ($record->is($music)) {
                return false;
            }
        });

        $this->from(route('admin.music.edit', $music))
            ->put(route('admin.music.update', $music), [
                'title' => 'Changed Metadata',
                'language' => 'si',
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.music.edit', $music))
            ->assertSessionHasErrors('midi_file');

        $this->assertSame('Original Metadata', $music->fresh()->title);
    }

    public function test_guests_and_non_admin_users_cannot_access_music_management(): void
    {
        auth()->logout();

        $this->get(route('admin.music.index'))->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.music.index'))
            ->assertForbidden();
    }
}
