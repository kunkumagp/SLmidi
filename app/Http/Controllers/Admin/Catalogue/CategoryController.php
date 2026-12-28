<?php

namespace App\Http\Controllers\Admin\Catalogue;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Support\UniqueSlug;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $filters = request()->validate(['q' => ['nullable', 'string', 'max:100']]);

        $categories = Category::query()
            ->withCount('music')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('name', 'like', '%'.trim($search).'%'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create', ['category' => new Category()]);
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
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        if ($category->name !== $data['name']) {
            $data['slug'] = UniqueSlug::generate($data['name'], Category::class, $category->id, 180);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->music()->exists() || $category->songs()->exists()) {
            return back()->with('error', 'This category is assigned to music. Reassign those records before deleting it.');
        }

        try {
            $category->delete();
        } catch (QueryException) {
            return back()->with('error', 'This category is in use and cannot be deleted.');
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
