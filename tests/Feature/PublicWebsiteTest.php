<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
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

    private function midiUpload(string $name = 'sample.mid'): UploadedFile
    {
        $bytes = 'MThd'.pack('Nnnn', 6, 0, 1, 96).'MTrk'.pack('N', 4)."\x00\xFF\x2F\x00";

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    private function publish(string $title, string $language = 'en', ?Category $category = null, string $description = 'A test description', int $downloads = 0, ?string $artist = null): Music
    {
        $this->post(route('admin.music.store'), [
            'title' => $title,
            'artist' => $artist,
            'language' => $language,
            'category_ids' => $category ? [$category->id] : [],
            'description' => $description,
            'status' => 'published',
            'midi_file' => $this->midiUpload(),
            'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.index'));

        $music = Music::query()->where('title', $title)->firstOrFail();
        $music->forceFill(['download_count' => $downloads])->save();

        return $music->fresh();
    }

    public function test_homepage_shows_published_available_music_and_sections(): void
    {
        $this->publish('Published Song');
        $this->post(route('admin.music.store'), [
            'title' => 'Draft Song', 'language' => 'si', 'status' => 'draft',
            'midi_file' => $this->midiUpload('draft.mid'), 'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.index'));

        auth()->logout();
        $this->get(route('home'))->assertOk()
            ->assertSee('New music to discover.')
            ->assertSee('Popular MIDI Tracks')
            ->assertSee('Published Song')
            ->assertDontSee('Draft Song');
    }

    public function test_catalogue_lists_only_public_records_and_supports_language_filter(): void
    {
        $this->publish('Sinhala Track', 'si');
        $this->publish('English Track', 'en');
        $this->post(route('admin.music.store'), ['title' => 'Hidden Draft', 'language' => 'si', 'status' => 'draft', 'midi_file' => $this->midiUpload(), 'rights_confirmed' => '1']);

        auth()->logout();
        $this->get(route('music.index', ['language' => 'si']))->assertOk()
            ->assertSee('Sinhala Track')->assertDontSee('English Track')->assertDontSee('Hidden Draft');
    }

    public function test_catalogue_searches_title_and_description(): void
    {
        $this->publish('Ocean Melody', 'en', null, 'A calm piano arrangement');
        $this->publish('Mountain Theme', 'en', null, 'A lively ocean-inspired soundtrack');

        auth()->logout();
        $this->get(route('music.index', ['q' => 'Ocean']))->assertOk()
            ->assertSee('Ocean Melody')->assertSee('Mountain Theme');
    }

    public function test_catalogue_category_and_language_filters_compose(): void
    {
        $category = Category::create(['name' => 'Film Songs', 'slug' => 'film-songs', 'is_active' => true]);
        $this->publish('Sinhala Film', 'si', $category);
        $this->publish('English Film', 'en', $category);
        $this->publish('Sinhala Other', 'si');

        auth()->logout();
        $this->get(route('music.index', ['language' => 'si', 'category' => 'film-songs']))->assertOk()
            ->assertSee('Sinhala Film')->assertDontSee('English Film')->assertDontSee('Sinhala Other');
    }

    public function test_songs_page_filter_only_lists_main_genres(): void
    {
        Category::create(['name' => 'Sri Lankan music', 'slug' => 'sri-lankan-music']);
        Category::create(['name' => 'Baila', 'slug' => 'baila', 'parent_id' => Category::where('slug', 'sri-lankan-music')->value('id')]);

        auth()->logout();
        $this->get(route('music.index'))->assertOk()
            ->assertSee('Sri Lankan music')
            ->assertDontSee('Baila')
            ->assertDontSee('Add more categories')
            ->assertDontSee('Search all genres')
            ->assertDontSee('name="categories[]"', false);
    }

    public function test_main_genre_filter_composes_with_language_and_artist_search(): void
    {
        $mainGenre = Category::create(['name' => 'Sri Lankan music', 'slug' => 'sri-lankan-music']);
        $child = Category::create(['name' => 'Baila', 'slug' => 'baila', 'parent_id' => $mainGenre->id]);
        $this->publish('Sinhala Baila Result', 'si', $child, artist: 'Namal Udugama');
        $this->publish('Hindi Baila Excluded', 'hi', $child, artist: 'Namal Udugama');
        $this->publish('Sinhala Other Artist', 'si', $child, artist: 'Different Artist');

        auth()->logout();
        $this->get(route('music.index', ['q' => 'Namal', 'language' => 'si', 'category' => $mainGenre->slug]))->assertOk()
            ->assertSee('Sinhala Baila Result')
            ->assertDontSee('Hindi Baila Excluded')
            ->assertDontSee('Sinhala Other Artist');
    }

    public function test_inactive_category_music_is_not_publicly_listed(): void
    {
        $category = Category::create(['name' => 'Hidden Category', 'slug' => 'hidden-category', 'is_active' => false]);
        $music = $this->publish('Hidden Category Track', 'en', $category);

        auth()->logout();
        $this->get(route('music.index'))->assertOk()->assertDontSee('Hidden Category Track');
        $this->get(route('music.show', $music->slug))->assertNotFound();
    }

    public function test_parent_genre_filter_includes_active_descendant_categories(): void
    {
        $parent = Category::create(['name' => 'Sri Lankan genres', 'slug' => 'sl-genres']);
        $child = Category::create(['name' => 'Baila', 'slug' => 'sl-baila', 'parent_id' => $parent->id]);
        $this->publish('Baila descendant track', 'si', $child);
        $this->publish('Unrelated track');

        auth()->logout();
        $this->get(route('music.index', ['category' => 'sl-genres']))->assertOk()
            ->assertSee('Baila descendant track')->assertDontSee('Unrelated track');
        $this->get(route('genres.show', $parent))->assertOk()->assertSee('Baila descendant track');
    }

    public function test_homepage_and_direct_download_hide_music_in_inactive_categories(): void
    {
        $category = Category::create(['name' => 'Disabled Category', 'slug' => 'disabled-category', 'is_active' => false]);
        $music = $this->publish('Disabled Category Track', 'en', $category);

        auth()->logout();

        $this->get(route('home'))->assertOk()->assertDontSee('Disabled Category Track');
        $this->get(route('music.download', $music->slug))->assertNotFound();
        $this->assertSame(0, $music->fresh()->download_count);
        $this->assertDatabaseMissing('download_events', ['music_id' => $music->id]);
    }

    public function test_public_pages_include_baseline_security_headers(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_catalogue_pagination_preserves_search_and_filter_parameters(): void
    {
        for ($i = 1; $i <= 13; $i++) {
            $this->publish('Page Track '.$i, 'en');
        }

        auth()->logout();
        $this->get(route('music.index', ['language' => 'en', 'q' => 'Page', 'page' => 2]))->assertOk()
            ->assertSee('language=en', false)
            ->assertSee('q=Page', false)
            ->assertSee('Page Track 1');
    }

    public function test_music_detail_has_title_description_and_controlled_download_link(): void
    {
        $music = $this->publish('Detail Song', 'hi', null, 'An expressive Hindi melody');

        auth()->logout();
        $this->get(route('music.show', $music->slug))->assertOk()
            ->assertSee('<title>Detail Song — SLmidi</title>', false)
            ->assertSee('name="description" content="An expressive Hindi melody"', false)
            ->assertSee(route('music.download', $music->slug), false)
            ->assertSee('Download MIDI');
    }

    public function test_music_metadata_is_html_escaped_on_public_detail_pages(): void
    {
        $music = $this->publish('<script>alert(1)</script>');

        auth()->logout();

        $this->get(route('music.show', $music->slug))->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_unpublished_music_detail_returns_404(): void
    {
        $music = $this->publish('Private Record');
        $music->forceFill(['status' => 'draft'])->save();
        auth()->logout();

        $this->get(route('music.show', $music->slug))->assertNotFound();
    }

    public function test_unconfirmed_or_unsafe_private_records_are_not_public(): void
    {
        $unconfirmed = $this->publish('Unconfirmed Track');
        $unconfirmed->forceFill(['rights_confirmed_at' => null, 'rights_confirmed_by' => null])->save();

        $unsafe = $this->publish('Unsafe Path Track');
        $unsafe->forceFill(['midi_path' => '../public/unsafe.mid'])->save();

        auth()->logout();
        $this->get(route('music.index'))->assertOk()
            ->assertDontSee('Unconfirmed Track')
            ->assertDontSee('Unsafe Path Track');
        $this->get(route('music.show', $unconfirmed->slug))->assertNotFound();
        $this->get(route('music.show', $unsafe->slug))->assertNotFound();
    }

    public function test_missing_private_file_is_hidden_from_home_catalogue_and_detail(): void
    {
        $music = $this->publish('Missing File Track');
        Storage::disk('private')->delete($music->midi_path);
        auth()->logout();

        $this->get(route('home'))->assertOk()->assertDontSee('Missing File Track');
        $this->get(route('music.index'))->assertOk()->assertDontSee('Missing File Track');
        $this->get(route('music.show', $music->slug))->assertNotFound();
    }

    public function test_download_button_uses_existing_controlled_download_endpoint(): void
    {
        $music = $this->publish('Download Link Track');
        auth()->logout();

        $this->get(route('music.show', $music->slug))->assertOk()
            ->assertSee(route('music.download', $music->slug), false);
        $this->get(route('music.download', $music->slug))->assertOk();
        $this->assertSame(1, $music->fresh()->download_count);
    }

    public function test_invalid_language_filter_is_rejected(): void
    {
        auth()->logout();
        $this->getJson(route('music.index', ['language' => 'fr']))->assertUnprocessable();
    }

    public function test_category_filter_only_accepts_existing_category_slug(): void
    {
        auth()->logout();
        $this->getJson(route('music.index', ['category' => 'not-a-category']))->assertUnprocessable();
    }

    public function test_catalogue_search_matches_artist_name(): void
    {
        $this->publish('Evening Melody', 'en', null, 'A gentle instrumental', 0, 'Nila Perera');

        auth()->logout();

        $this->get(route('music.index', ['q' => 'Nila Perera']))->assertOk()
            ->assertSee('Evening Melody')
            ->assertSee('Nila Perera');
    }

    public function test_artist_directory_shows_only_artists_with_available_public_tracks(): void
    {
        $this->publish('Nila Track', 'si', null, 'A Sinhala song', 0, 'Nila Perera');
        $this->publish('Maya Track', 'en', null, 'An English song', 0, 'Maya Fernando');

        $this->post(route('admin.music.store'), [
            'title' => 'Draft Artist Track',
            'artist' => 'Hidden Draft Artist',
            'language' => 'si',
            'status' => 'draft',
            'midi_file' => $this->midiUpload('artist-draft.mid'),
            'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.index'));

        $missing = $this->publish('Missing Artist Track', 'hi', null, 'No available file', 0, 'Unavailable Artist');
        Storage::disk('private')->delete($missing->midi_path);

        auth()->logout();

        $this->get(route('artists.index'))->assertOk()
            ->assertSee('Nila Perera')
            ->assertSee('Maya Fernando')
            ->assertDontSee('Hidden Draft Artist')
            ->assertDontSee('Unavailable Artist');
    }

    public function test_about_and_contact_pages_render_with_shared_public_navigation(): void
    {
        $this->get(route('about'))->assertOk()
            ->assertSee('Music connects us.')
            ->assertSee('About Us');

        $this->get(route('contact'))->assertOk()
            ->assertSee('talk music.')
            ->assertSee('Public contact channel is not configured yet.')
            ->assertDontSee('message sent');

        $this->get(route('artists.index'))->assertOk()
            ->assertSee('Artists');
    }
}
