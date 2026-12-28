<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-8 space-y-6 rounded-2xl border border-white/10 bg-slate-900 p-6">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <div><label for="title" class="mb-2 block text-sm font-semibold text-slate-200">Music title *</label><input id="title" name="title" required maxlength="200" value="{{ old('title', $music->title) }}" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white">@error('title')<p class="mt-1 text-sm text-rose-300">{{ $message }}</p>@enderror</div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div><label for="language" class="mb-2 block text-sm font-semibold text-slate-200">Content language *</label><select id="language" name="language" required class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white"><option value="">Choose language</option><option value="si" @selected(old('language', $music->language) === 'si')>Sinhala</option><option value="en" @selected(old('language', $music->language) === 'en')>English</option><option value="hi" @selected(old('language', $music->language) === 'hi')>Hindi</option></select>@error('language')<p class="mt-1 text-sm text-rose-300">{{ $message }}</p>@enderror</div>
        <div><label for="category_id" class="mb-2 block text-sm font-semibold text-slate-200">Category</label><select id="category_id" name="category_id" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white"><option value="">Uncategorized</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $music->category_id) === (string) $category->id)>{{ $category->name }}{{ $category->is_active ? '' : ' (inactive)' }}</option>@endforeach</select>@error('category_id')<p class="mt-1 text-sm text-rose-300">{{ $message }}</p>@enderror</div>
    </div>
    <div><label for="description" class="mb-2 block text-sm font-semibold text-slate-200">Description</label><textarea id="description" name="description" rows="5" maxlength="5000" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white">{{ old('description', $music->description) }}</textarea>@error('description')<p class="mt-1 text-sm text-rose-300">{{ $message }}</p>@enderror</div>
    <section class="space-y-4 rounded-xl border border-white/10 bg-slate-950/70 p-4">
        <div><h2 class="font-semibold text-white">MIDI file</h2><p class="mt-1 text-xs text-slate-400">Valid Standard MIDI files (.mid or .midi), up to {{ number_format(config('slmidi.midi_max_kilobytes') / 1024, 0) }} MB. Files are stored privately; no public file URL is created.</p></div>
        @if ($music->midi_path)
            <div class="rounded-lg bg-slate-900 p-3 text-sm text-slate-200">
                <p><span class="text-slate-400">Current file:</span> {{ $music->original_filename }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ number_format(($music->midi_size_bytes ?? 0) / 1024, 1) }} KB · SHA-256 {{ $music->midi_sha256 }}</p>
                <p class="mt-1 text-xs {{ $music->rights_confirmed_at ? 'text-emerald-300' : 'text-amber-300' }}">{{ $music->rights_confirmed_at ? 'Redistribution rights confirmed' : 'Rights confirmation required' }}</p>
            </div>
            <label class="flex items-start gap-3 text-sm text-slate-300"><input type="checkbox" name="remove_midi" value="1" @checked(old('remove_midi')) class="mt-1 rounded border-white/20 bg-slate-900">Remove current MIDI file (save as draft first).</label>
            @error('remove_midi')<p class="text-sm text-rose-300">{{ $message }}</p>@enderror
        @else
            <p class="text-xs text-slate-500">No MIDI file has been uploaded yet.</p>
        @endif
        <div><label for="midi_file" class="mb-2 block text-sm font-semibold text-slate-200">{{ $music->midi_path ? 'Replace MIDI file' : 'Choose MIDI file' }}</label><input id="midi_file" type="file" name="midi_file" accept=".mid,.midi,audio/midi,audio/x-midi" class="block w-full text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-slate-950">@error('midi_file')<p class="mt-1 text-sm text-rose-300">{{ $message }}</p>@enderror</div>
        <label class="flex items-start gap-3 text-sm text-slate-300"><input type="checkbox" name="rights_confirmed" value="1" @checked(old('rights_confirmed')) class="mt-1 rounded border-white/20 bg-slate-900"><span>I confirm that I own this MIDI file or have legal permission to distribute it. Replacing a file requires a new confirmation.</span></label>
        @error('rights_confirmed')<p class="text-sm text-rose-300">{{ $message }}</p>@enderror
    </section>
    <div><label for="status" class="mb-2 block text-sm font-semibold text-slate-200">Publication status *</label><select id="status" name="status" required class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white"><option value="draft" @selected(old('status', $music->status ?: 'draft') === 'draft')>Draft</option><option value="published" @selected(old('status', $music->status) === 'published')>Published</option></select><p class="mt-2 text-xs text-slate-500">Publishing requires a valid private MIDI file and current rights confirmation. Unpublish before removing a file.</p>@error('status')<p class="mt-1 text-sm text-rose-300">{{ $message }}</p>@enderror</div>
    <div class="flex flex-wrap gap-3"><button class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-cyan-300">Save music</button><a href="{{ route('admin.music.index') }}" class="rounded-xl border border-white/10 px-5 py-3 text-sm font-semibold text-slate-200">Cancel</a></div>
</form>
