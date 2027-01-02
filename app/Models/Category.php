<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['parent_id', 'is_seeded', 'name', 'slug', 'name_si', 'name_en', 'name_hi', 'description', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_seeded' => 'boolean', 'sort_order' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            if ($category->parent_id === null) {
                return;
            }

            if ((int) $category->parent_id === (int) $category->getKey()) {
                throw ValidationException::withMessages(['parent_id' => 'A category cannot be its own parent.']);
            }

            $parentGraph = self::query()->pluck('parent_id', 'id')->map(fn ($id) => $id === null ? null : (int) $id)->all();
            $seen = [(int) $category->getKey() => true];
            $cursorId = (int) $category->parent_id;
            while (array_key_exists($cursorId, $parentGraph) && $parentGraph[$cursorId] !== null) {
                if (isset($seen[$cursorId])) {
                    throw ValidationException::withMessages(['parent_id' => 'This parent would create a circular category hierarchy.']);
                }
                $seen[$cursorId] = true;
                $cursorId = (int) $parentGraph[$cursorId];
            }
        });
    }

    public function music(): BelongsToMany
    {
        return $this->songs();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Music::class, 'category_music')->withTimestamps();
    }

    public function ancestors(): array
    {
        $ancestors = [];
        $seen = [$this->id => true];
        $categories = self::query()->get()->keyBy('id');
        $parent = $categories->get($this->parent_id);

        while ($parent && ! isset($seen[$parent->id])) {
            $seen[$parent->id] = true;
            $ancestors[] = $parent;
            $parent = $categories->get($parent->parent_id);
        }

        return array_reverse($ancestors);
    }

    public function descendantIds(bool $includeSelf = true): array
    {
        $ids = $includeSelf ? [$this->id] : [];
        $seen = [$this->id => true];
        $frontier = [$this->id];
        $childrenByParent = self::query()->get(['id', 'parent_id'])->groupBy('parent_id');

        while ($frontier !== []) {
            $children = collect($frontier)->flatMap(fn ($parentId) => $childrenByParent->get($parentId, collect())->pluck('id'))->filter(function ($id) use (&$seen): bool {
                if (isset($seen[$id])) {
                    return false;
                }
                $seen[$id] = true;

                return true;
            })->all();
            $ids = array_merge($ids, $children);
            $frontier = $children;
        }

        return array_values(array_unique($ids));
    }
}
