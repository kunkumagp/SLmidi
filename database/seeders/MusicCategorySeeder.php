<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use JsonException;

class MusicCategorySeeder extends Seeder
{
    private const LEGACY_CATEGORY_SLUGS = ['traditional-music', 'film-songs', 'pop-music'];

    /** @var array<string, array{parent_slug: ?string, name: string}> */
    private array $index = [];

    /** @var array<string, Category> */
    private array $existingBySlug = [];

    public function run(): void
    {
        $path = database_path('data/music_categories.json');
        if (! File::exists($path)) {
            throw new \RuntimeException('Music category dataset is missing: '.$path);
        }

        try {
            $dataset = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new \RuntimeException('Music category dataset is not valid JSON: '.$exception->getMessage(), previous: $exception);
        }

        $this->validateDataset($dataset);
        $this->validateExistingCategories();
        $this->validateRemovableCategoriesAreUnassigned();
        Category::withoutEvents(function () use ($dataset): void {
            DB::transaction(function () use ($dataset): void {
                foreach ($dataset as $category) {
                    $this->importNode($category, null);
                }
                $this->validateRemovableCategoriesAreUnassigned();
                $this->removeObsoleteSeededCategories();
            });
        });

        $roots = count(array_filter($this->index, fn (array $item) => $item['parent_slug'] === null));
        $this->command?->info(sprintf('Validated and synchronized %d music categories (%d roots, %d descendants; max depth %d).', count($this->index), $roots, count($this->index) - $roots, $this->maximumDepth($dataset)));
    }

    private function validateDataset(mixed $dataset): void
    {
        if (! is_array($dataset) || ! array_is_list($dataset) || $dataset === []) {
            throw new \RuntimeException('The music category dataset must be a non-empty list of categories.');
        }
        $this->index = [];
        foreach ($dataset as $category) {
            $this->validateNode($category, null);
        }
    }

    private function validateNode(mixed $node, ?string $parentSlug): void
    {
        if (! is_array($node)
            || ! is_string($node['name'] ?? null) || trim($node['name']) === ''
            || mb_strlen($node['name']) > 150
            || ! is_string($node['name_en'] ?? null) || trim($node['name_en']) === ''
            || mb_strlen($node['name_en']) > 150
            || ! is_string($node['slug'] ?? null) || mb_strlen($node['slug']) > 180 || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $node['slug'])
            || ! is_int($node['sort_order'] ?? null) || $node['sort_order'] < 0 || $node['sort_order'] > 65535
            || ! is_bool($node['is_active'] ?? null)
            || (isset($node['name_si']) && (! is_string($node['name_si']) || mb_strlen($node['name_si']) > 150))
            || (isset($node['name_hi']) && (! is_string($node['name_hi']) || mb_strlen($node['name_hi']) > 150))
            || (isset($node['description']) && ! is_string($node['description']))) {
            throw new \RuntimeException('A music category dataset entry is malformed: '.json_encode($node, JSON_UNESCAPED_UNICODE));
        }
        if (isset($this->index[$node['slug']])) {
            throw new \RuntimeException('Duplicate music category slug in dataset: '.$node['slug']);
        }

        $this->index[$node['slug']] = ['parent_slug' => $parentSlug, 'name' => $node['name']];
        $children = $node['children'] ?? [];
        if (! is_array($children) || ! array_is_list($children)) {
            throw new \RuntimeException('Children must be a list for category '.$node['slug'].'.');
        }
        foreach ($children as $child) {
            $this->validateNode($child, $node['slug']);
        }
    }

    private function validateExistingCategories(): void
    {
        $conflicts = [];
        $this->existingBySlug = Category::query()->get()->keyBy('slug')->all();
        foreach ($this->existingBySlug as $existing) {
            if (! isset($this->index[$existing->slug])) {
                continue;
            }
            $definition = $this->index[$existing->slug];
            if ($existing->is_seeded) {
                continue;
            }
            $parent = $definition['parent_slug'] === null
                ? 0
                : ($this->existingBySlug[$definition['parent_slug']]->id ?? -1);
            if (mb_strtolower($existing->name) !== mb_strtolower($definition['name'])
                || (int) ($existing->parent_id ?? 0) !== (int) $parent) {
                $conflicts[] = $existing->slug;
            }
        }
        if ($conflicts !== []) {
            throw new \RuntimeException('Music category seed conflicts with existing administrator data: '.implode(', ', $conflicts).'. Resolve these slugs and parents before seeding.');
        }
    }

    private function removableCategoriesQuery()
    {
        return Category::query()
            ->whereNotIn('slug', array_keys($this->index))
            ->where(function ($query): void {
                $query->where('is_seeded', true)
                    ->orWhereIn('slug', self::LEGACY_CATEGORY_SLUGS);
            });
    }

    private function validateRemovableCategoriesAreUnassigned(): void
    {
        $categoryIds = $this->removableCategoriesQuery()->pluck('id');
        if ($categoryIds->isEmpty()) {
            return;
        }

        $assignedCount = DB::table('category_music')->whereIn('category_id', $categoryIds)->count();
        if ($assignedCount > 0) {
            throw new \RuntimeException(sprintf(
                'Cannot replace obsolete seeded categories: %d music-category assignments still reference them. Reassign those tracks before reseeding.',
                $assignedCount
            ));
        }
    }

    private function removeObsoleteSeededCategories(): void
    {
        $remaining = $this->removableCategoriesQuery()->get()->keyBy('id');

        while ($remaining->isNotEmpty()) {
            $leaf = $remaining->first(fn (Category $category): bool => ! Category::query()->where('parent_id', $category->id)->exists());
            if (! $leaf) {
                throw new \RuntimeException('Obsolete seeded categories could not be removed because their hierarchy contains a cycle.');
            }

            $leaf->delete();
            $remaining->forget($leaf->id);
        }
    }

    /** @param array<string, mixed> $data */
    private function importNode(array $data, ?Category $parent): Category
    {
        $attributes = [
            'parent_id' => $parent?->id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'name_si' => $data['name_si'] ?? null,
            'name_en' => $data['name_en'],
            'name_hi' => $data['name_hi'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'],
            'sort_order' => $data['sort_order'],
            'is_seeded' => true,
        ];
        $category = $this->existingBySlug[$data['slug']] ?? null;
        if (! $category) {
            $category = new Category($attributes);
            $category->save();
            $this->existingBySlug[$data['slug']] = $category;
        } elseif ($category->is_seeded) {
            $category->forceFill($attributes)->save();
        }
        foreach ($data['children'] ?? [] as $child) {
            $this->importNode($child, $category);
        }

        return $category;
    }

    private function maximumDepth(array $nodes, int $depth = 1): int
    {
        $maximum = $depth;
        foreach ($nodes as $node) {
            if (($node['children'] ?? []) !== []) {
                $maximum = max($maximum, $this->maximumDepth($node['children'], $depth + 1));
            }
        }

        return $maximum;
    }
}
