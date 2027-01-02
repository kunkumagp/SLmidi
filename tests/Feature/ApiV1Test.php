<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        app('cache')->flush();
        Storage::fake('private');
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    private function midiUpload(string $name = 'api-sample.mid'): UploadedFile
    {
        $bytes = 'MThd'.pack('Nnnn', 6, 0, 1, 96).'MTrk'.pack('N', 4)."\x00\xFF\x2F\x00";

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    private function publish(string $title, string $language = 'en', ?Category $category = null, string $description = 'API test description'): Music
    {
        $this->post(route('admin.music.store'), [
            'title' => $title,
            'language' => $language,
            'category_ids' => $category ? [$category->id] : [],
            'description' => $description,
            'status' => 'published',
            'midi_file' => $this->midiUpload(),
            'rights_confirmed' => '1',
        ])->assertRedirect(route('admin.music.index'));

        return Music::query()->where('title', $title)->firstOrFail();
    }

    public function test_music_endpoint_returns_consistent_paginated_json(): void
    {
        $this->publish('API Track One');
        $this->publish('API Track Two');
        $this->publish('API Track Three');

        auth()->logout();
        $response = $this->get('/api/v1/music?per_page=2');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['success', 'data', 'meta' => ['current_page', 'per_page', 'total', 'last_page'], 'links' => ['first', 'last', 'prev', 'next']]);

        $this->get('/api/v1/music?per_page=2&page=2')->assertOk()
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonCount(1, 'data');
    }

    public function test_api_uses_database_pagination_before_checking_file_availability(): void
    {
        $this->publish('Bounded API Track One');
        $this->publish('Bounded API Track Two');
        $this->publish('Bounded API Track Three');

        auth()->logout();
        DB::flushQueryLog();
        DB::enableQueryLog();

        try {
            $response = $this->get('/api/v1/music?per_page=2');
            $queries = DB::getQueryLog();
        } finally {
            DB::disableQueryLog();
        }

        $response->assertOk()->assertJsonCount(2, 'data');

        $boundedMusicSelect = collect($queries)->first(function (array $query): bool {
            $sql = strtolower($query['query']);

            return str_contains($sql, 'from "music"')
                && str_contains($sql, 'limit 2');
        });

        $this->assertNotNull($boundedMusicSelect, 'The API must fetch only the requested database page.');
    }

    public function test_music_endpoint_filters_by_language_and_active_category(): void
    {
        $category = Category::create(['name' => 'API Category', 'slug' => 'api-category', 'is_active' => true]);
        $this->publish('Sinhala API Track', 'si', $category);
        $this->publish('English API Track', 'en', $category);
        $this->publish('Sinhala Other Track', 'si');

        auth()->logout();
        $this->get('/api/v1/music?language=si&category=api-category')->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Sinhala API Track');
    }

    public function test_api_parent_category_filter_includes_descendants(): void
    {
        $parent = Category::create(['name' => 'API family', 'slug' => 'api-family']);
        $child = Category::create(['name' => 'API subgenre', 'slug' => 'api-subgenre', 'parent_id' => $parent->id]);
        $this->publish('API descendant track', 'si', $child);

        auth()->logout();
        $this->get('/api/v1/music?category=api-family')->assertOk()
            ->assertJsonPath('data.0.title', 'API descendant track')
            ->assertJsonPath('data.0.categories.0.slug', 'api-subgenre');
    }

    public function test_search_endpoint_requires_query_and_searches_title_and_description(): void
    {
        $this->publish('Ocean API Song', 'en', null, 'Calm piano');
        $this->publish('Mountain API Song', 'en', null, 'Ocean inspired theme');

        auth()->logout();
        $this->get('/api/v1/search')->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['message', 'errors' => ['q']]);

        $this->get('/api/v1/search?q=Ocean')->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_detail_returns_public_resource_without_private_file_metadata(): void
    {
        $music = $this->publish('API Detail Song', 'hi');

        auth()->logout();
        $response = $this->get('/api/v1/music/'.$music->slug);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'API Detail Song')
            ->assertJsonPath('data.language', 'hi')
            ->assertJsonPath('data.links.download', route('music.download', $music->slug))
            ->assertJsonMissingPath('data.midi_path')
            ->assertJsonMissingPath('data.midi_sha256')
            ->assertJsonMissingPath('data.rights_confirmed_by');
    }

    public function test_categories_endpoint_returns_active_categories_only(): void
    {
        Category::create(['name' => 'Active API Category', 'slug' => 'active-api-category', 'is_active' => true]);
        Category::create(['name' => 'Inactive API Category', 'slug' => 'inactive-api-category', 'is_active' => false]);

        auth()->logout();
        $this->get('/api/v1/categories')->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'active-api-category');
    }

    public function test_api_does_not_expose_drafts_unconfirmed_missing_or_unsafe_files(): void
    {
        $draft = $this->publish('API Draft Record');
        $draft->forceFill(['status' => 'draft'])->save();

        $unconfirmed = $this->publish('API Unconfirmed Record');
        $unconfirmed->forceFill(['rights_confirmed_at' => null, 'rights_confirmed_by' => null])->save();

        $missing = $this->publish('API Missing File Record');
        Storage::disk('private')->delete($missing->midi_path);

        $inactiveCategory = Category::create(['name' => 'API Inactive Category', 'slug' => 'api-inactive-category', 'is_active' => false]);
        $inactive = $this->publish('API Inactive Category Record', 'en', $inactiveCategory);

        $unsafe = $this->publish('API Unsafe Path Record');
        $unsafe->forceFill(['midi_path' => '../public/exposed.mid'])->save();

        auth()->logout();
        $this->get('/api/v1/music')->assertOk()
            ->assertJsonCount(0, 'data');

        foreach ([$draft, $unconfirmed, $missing, $inactive, $unsafe] as $record) {
            $this->get('/api/v1/music/'.$record->slug)->assertNotFound()
                ->assertJsonPath('success', false);
        }
    }

    public function test_api_rejects_invalid_filters_and_caps_page_size(): void
    {
        auth()->logout();
        $this->get('/api/v1/music?language=fr')->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['language']]);

        $this->get('/api/v1/music?per_page=51')->assertUnprocessable()
            ->assertJsonStructure(['errors' => ['per_page']]);

        $this->get('/api/v1/music?category=unknown')->assertUnprocessable()
            ->assertJsonStructure(['errors' => ['category']]);
    }

    public function test_api_rate_limit_returns_a_consistent_json_error(): void
    {
        auth()->logout();

        for ($attempt = 0; $attempt < 60; $attempt++) {
            $this->get('/api/v1/categories')->assertOk();
        }

        $this->get('/api/v1/categories')->assertStatus(429)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Too many requests.');
    }

    public function test_api_unknown_resource_and_unsupported_write_method_return_json_errors(): void
    {
        auth()->logout();
        $this->get('/api/v1/music/not-a-real-track')->assertNotFound()
            ->assertJsonPath('success', false);
        $this->post('/api/v1/music')->assertStatus(405)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'HTTP method not allowed.');
    }
}
