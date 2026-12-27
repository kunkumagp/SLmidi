<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SlmidiFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_homepage_displays_the_slmidi_landing_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SLmidi')
            ->assertSee('Sinhala MIDI')
            ->assertSee('English MIDI')
            ->assertSee('Hindi MIDI');
    }

    public function test_unknown_pages_use_the_custom_not_found_page(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Error 404')
            ->assertSee('Back to SLmidi');
    }

    public function test_catalogue_tables_exist_after_migration(): void
    {
        $this->assertTrue(Schema::hasTable('categories'));
        $this->assertTrue(Schema::hasTable('music'));
        $this->assertTrue(Schema::hasTable('download_events'));
    }

    public function test_category_music_and_download_event_relationships_work(): void
    {
        $category = Category::create(['name' => 'Test Category', 'slug' => 'test-category']);
        $music = $category->music()->make([
            'title' => 'Test Melody',
            'language' => 'en',
            'status' => 'draft',
        ]);
        $music->forceFill(['slug' => 'test-melody'])->save();
        $event = $music->downloadEvents()->create(['downloaded_at' => now()]);

        $this->assertSame($category->id, $music->category->id);
        $this->assertSame($music->id, $event->music->id);
        $this->assertCount(1, $category->music);
        $this->assertCount(1, $music->downloadEvents);
    }

    public function test_database_seeder_adds_only_fictional_category_metadata(): void
    {
        $this->seed();

        $this->assertDatabaseCount('categories', 3);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
        $this->assertDatabaseHas('categories', ['slug' => 'traditional-music']);
    }
}
