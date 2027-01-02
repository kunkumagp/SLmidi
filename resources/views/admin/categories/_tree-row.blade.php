<details class="rounded-2xl border border-white/10 bg-slate-900" @if(request()->filled('q')) open @endif>
    <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 px-5 py-4">
        <div><span class="font-semibold text-white">{{ $category->name }}</span><span class="ml-2 text-xs text-slate-500">{{ $category->slug }}</span><p class="mt-1 text-xs text-slate-500">{{ $category->name_si ?: '—' }} / {{ $category->name_en ?: '—' }} / {{ $category->name_hi ?: '—' }}</p></div>
        <div class="flex items-center gap-3 text-xs"><span class="text-slate-300">{{ $category->songs_count }} music</span><span class="rounded-full px-3 py-1 {{ $category->is_active ? 'bg-emerald-400/10 text-emerald-300' : 'bg-slate-700 text-slate-300' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></div>
    </summary>
    <div class="flex flex-wrap items-center gap-3 border-t border-white/5 px-5 py-3 text-xs">
        <a class="text-cyan-300 hover:text-cyan-200" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="text-rose-300 hover:text-rose-200" type="submit">Delete</button></form>
        @if($category->tree_children->isNotEmpty())<span class="text-slate-500">{{ $category->tree_children->count() }} direct subcategories</span>@endif
    </div>
    @if($category->tree_children->isNotEmpty())<div class="space-y-2 border-t border-white/5 p-3 pl-5 sm:pl-8">@foreach($category->tree_children as $child)@include('admin.categories._tree-row',['category'=>$child])@endforeach</div>@endif
</details>
