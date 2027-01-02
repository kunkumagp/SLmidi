<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Music;
use App\Models\User;
use Database\Seeders\MusicCategorySeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HierarchicalCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_category_tree_supports_descendants_and_rejects_circular_parenting(): void
    {
        $root = Category::create(['name' => 'Family', 'slug' => 'test-family']);
        $child = Category::create(['name' => 'Child', 'slug' => 'test-child', 'parent_id' => $root->id]);
        $leaf = Category::create(['name' => 'Leaf', 'slug' => 'test-leaf', 'parent_id' => $child->id]);

        $this->assertSame([$root->id, $child->id, $leaf->id], $root->descendantIds());
        $this->assertSame([$root->id, $child->id], array_map(fn (Category $category) => $category->id, $leaf->ancestors()));

        $this->from(route('admin.categories.edit', $root))
            ->put(route('admin.categories.update', $root), ['name' => 'Family', 'parent_id' => $leaf->id, 'sort_order' => 0, 'is_active' => 1])
            ->assertSessionHasErrors('parent_id');

        $this->assertNull($root->fresh()->parent_id);
    }

    public function test_music_can_have_multiple_categories_and_category_deletion_is_restricted(): void
    {
        $first = Category::create(['name' => 'First', 'slug' => 'first']);
        $second = Category::create(['name' => 'Second', 'slug' => 'second']);
        $music = new Music(['title' => 'Multiple labels', 'language' => 'en', 'status' => 'draft']);
        $music->forceFill(['slug' => 'multiple-labels'])->save();
        $music->categories()->attach([$first->id, $second->id]);

        $this->assertCount(2, $music->fresh()->categories);
        $this->assertNotNull(DB::table('category_music')->where('music_id', $music->id)->value('created_at'));
        $this->delete(route('admin.categories.destroy', $first))->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $first->id]);
    }

    public function test_hierarchical_category_seeder_is_idempotent_and_preserves_existing_admin_rows(): void
    {
        $custom = Category::create(['name' => 'Administrator style', 'slug' => 'admin-style']);
        $this->seed(MusicCategorySeeder::class);
        $count = Category::count();
        $this->seed(MusicCategorySeeder::class);

        $this->assertSame(447, $count);
        $this->assertSame($count, Category::count());
        $this->assertSame($custom->id, Category::where('slug', 'admin-style')->value('id'));
        $this->assertSame('sri-lankan', Category::where('slug', 'baila')->firstOrFail()->parent->slug);
        $this->assertSame('film-songs', Category::where('slug', 'film-songs')->value('slug'));
    }

    public function test_category_dataset_validation_rejects_duplicate_slugs(): void
    {
        $seeder = new MusicCategorySeeder;
        $method = new \ReflectionMethod($seeder, 'validateDataset');
        $node = ['name' => 'Style', 'name_en' => 'Style', 'slug' => 'style', 'sort_order' => 1, 'is_active' => true];

        try {
            $method->invoke($seeder, [$node, $node]);
            $this->fail('Duplicate slugs must fail validation.');
        } catch (\ReflectionException $exception) {
            throw $exception;
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Duplicate music category slug', $exception->getMessage());
        }
    }

    public function test_safe_migration_up_and_down_preserve_a_legacy_single_category_assignment(): void
    {
        $previous = DB::getDefaultConnection();
        config(['database.connections.category_migration_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true,
        ]]);
        DB::purge('category_migration_test');
        DB::setDefaultConnection('category_migration_test');

        try {
            Schema::create('categories', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();
            });
            Schema::create('music', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('categories')->restrictOnDelete();
                $table->string('status')->default('draft');
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
                $table->index(['category_id', 'status', 'published_at']);
            });
            Schema::create('category_music', function (Blueprint $table): void {
                $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
                $table->foreignId('music_id')->constrained('music')->cascadeOnDelete();
                $table->primary(['category_id', 'music_id']);
                $table->index('music_id');
            });

            $categoryId = DB::table('categories')->insertGetId(['name' => 'Legacy', 'slug' => 'legacy', 'created_at' => now(), 'updated_at' => now()]);
            $musicId = DB::table('music')->insertGetId(['category_id' => $categoryId, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('category_music')->insert(['category_id' => $categoryId, 'music_id' => $musicId]);
            $migration = require database_path('migrations/2027_01_02_000000_add_hierarchical_music_categories.php');
            $migration->up();

            $this->assertFalse(Schema::hasColumn('music', 'category_id'));
            $this->assertDatabaseHas('category_music', ['category_id' => $categoryId, 'music_id' => $musicId]);
            $this->assertTrue(Schema::hasColumn('category_music', 'created_at'));
            $this->assertNotNull(DB::table('category_music')->value('created_at'));
            $this->assertSame(1, DB::table('category_music')->count());

            $migration->down();
            $this->assertTrue(Schema::hasColumn('music', 'category_id'));
            $this->assertDatabaseHas('music', ['id' => $musicId, 'category_id' => $categoryId]);
        } finally {
            DB::disconnect('category_migration_test');
            DB::setDefaultConnection($previous);
        }
    }

    public function test_rollback_refuses_to_drop_multiple_assignments(): void
    {
        $first = Category::create(['name' => 'One', 'slug' => 'one']);
        $second = Category::create(['name' => 'Two', 'slug' => 'two']);
        $music = new Music(['title' => 'No-loss rollback', 'language' => 'en', 'status' => 'draft']);
        $music->forceFill(['slug' => 'no-loss-rollback'])->save();
        $music->categories()->attach([$first->id, $second->id]);

        $migration = require database_path('migrations/2027_01_02_000000_add_hierarchical_music_categories.php');
        try {
            $migration->down();
            $this->fail('Rollback should not discard multiple category assignments.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('multiple category assignments', $exception->getMessage());
        }
        $this->assertSame(2, $music->categories()->count());
        $this->assertFalse(Schema::hasColumn('music', 'category_id'));
    }
}
