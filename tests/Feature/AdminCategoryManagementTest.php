<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_can_view_category_list_and_create_a_category(): void
    {
        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Categories');

        $this->post(route('admin.categories.store'), [
            'name' => 'Film Songs',
            'name_si' => 'චිත්‍රපට ගීත',
            'name_en' => 'Film Songs',
            'name_hi' => 'फ़िल्मी गीत',
            'description' => 'Songs from films.',
            'is_active' => '1',
            'sort_order' => '2',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Film Songs',
            'slug' => 'film-songs',
            'name_si' => 'චිත්‍රපට ගීත',
            'name_hi' => 'फ़िल्मी गीत',
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }

    public function test_category_slug_is_unique_and_generated_from_name(): void
    {
        $payload = ['name' => 'Film Songs', 'sort_order' => 0, 'is_active' => '1'];

        $this->post(route('admin.categories.store'), $payload);
        $this->post(route('admin.categories.store'), $payload);

        $this->assertDatabaseHas('categories', ['slug' => 'film-songs']);
        $this->assertDatabaseHas('categories', ['slug' => 'film-songs-1']);
    }

    public function test_admin_can_update_category_and_slug_changes_with_name(): void
    {
        $category = Category::create(['name' => 'Old Name', 'slug' => 'old-name', 'sort_order' => 0, 'is_active' => true]);

        $this->put(route('admin.categories.update', $category), [
            'name' => 'New Name',
            'name_si' => 'නව නම',
            'sort_order' => '4',
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'New Name', 'slug' => 'new-name', 'sort_order' => 4]);
    }

    public function test_category_validation_requires_a_name(): void
    {
        $this->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['name' => '', 'sort_order' => 0, 'is_active' => '1'])
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Film Songs', 'slug' => 'film-songs', 'sort_order' => 0, 'is_active' => true]);
        $music = new Music(['title' => 'Sample Track', 'language' => 'en', 'status' => 'draft']);
        $music->forceFill(['slug' => 'sample-track'])->save();
        $music->categories()->attach($category);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_delete_an_unused_category(): void
    {
        $category = Category::create(['name' => 'Unused', 'slug' => 'unused', 'sort_order' => 0, 'is_active' => true]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_guests_and_non_admin_users_cannot_access_category_management(): void
    {
        auth()->logout();

        $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }
}
