<?php

namespace App\Http\Controllers\Admin\Catalogue;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Support\UniqueSlug;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $filters = request()->validate(['q' => ['nullable', 'string', 'max:100']]);

        $all = Category::query()->withCount('songs')->orderBy('sort_order')->orderBy('name')->get();
        $nodes = $all->keyBy('id');
        foreach ($all as $category) {
            $category->setAttribute('tree_children', collect());
        }
        $roots = collect();
        foreach ($all as $category) {
            $category->parent_id && $nodes->has($category->parent_id)
                ? $nodes[$category->parent_id]->tree_children->push($category)
                : $roots->push($category);
        }

        $search = mb_strtolower(trim((string) ($filters['q'] ?? '')));
        if ($search !== '') {
            $matches = $all->filter(fn (Category $category): bool => str_contains(mb_strtolower(implode(' ', [$category->name, $category->name_en, $category->name_si, $category->name_hi])), $search));
            $keep = [];
            foreach ($matches as $match) {
                $keep[$match->id] = true;
                $parentId = $match->parent_id;
                while ($parentId && $nodes->has($parentId) && ! isset($keep[$parentId])) {
                    $keep[$parentId] = true;
                    $parentId = $nodes[$parentId]->parent_id;
                }
            }
            $prune = function (Collection $siblings) use (&$prune, $keep): Collection {
                return $siblings->filter(fn (Category $category) => isset($keep[$category->id]))->each(function (Category $category) use (&$prune): void {
                    $category->setAttribute('tree_children', $prune($category->tree_children));
                })->values();
            };
            $roots = $prune($roots);
        }

        $page = max(1, request()->integer('page', 1));
        $perPage = 15;
        $categories = new LengthAwarePaginator($roots->forPage($page, $perPage)->values(), $roots->count(), $perPage, $page, ['path' => request()->url(), 'query' => request()->query()]);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create', ['category' => new Category, 'parentOptions' => $this->parentOptions()]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = UniqueSlug::generate($data['name'], Category::class, null, 180);

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        $excludedIds = array_merge([$category->id], $category->descendantIds(false));
        $parentOptions = $this->parentOptions($excludedIds);

        return view('admin.categories.edit', compact('category', 'parentOptions'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        if ($category->name !== $data['name']) {
            $data['slug'] = UniqueSlug::generate($data['name'], Category::class, $category->id, 180);
        }
        $data['is_seeded'] = false;

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->with('error', 'Move or delete this category’s child categories before deleting it.');
        }

        if ($category->songs()->exists()) {
            return back()->with('error', 'This category is assigned to music. Reassign those records before deleting it.');
        }

        try {
            $category->delete();
        } catch (QueryException) {
            return back()->with('error', 'This category is in use and cannot be deleted.');
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    private function parentOptions(array $excludedIds = []): Collection
    {
        $categories = Category::query()->when($excludedIds !== [], fn ($query) => $query->whereNotIn('id', $excludedIds))->orderBy('name')->get();
        $byId = $categories->keyBy('id');
        foreach ($categories as $category) {
            $names = [$category->name];
            $parent = $byId->get($category->parent_id);
            while ($parent) {
                array_unshift($names, $parent->name);
                $parent = $byId->get($parent->parent_id);
            }
            $category->setAttribute('display_path', implode(' / ', $names));
        }

        return $categories;
    }
}
