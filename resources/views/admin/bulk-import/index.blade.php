@extends('layouts.admin')
@section('title','Bulk MIDI Import')
@section('content')
<div class="min-h-screen">@include('admin.partials.navigation')<main class="mx-auto max-w-7xl px-5 py-10 sm:px-8"><h1 class="text-3xl font-bold text-white">Bulk MIDI Import</h1><p class="mt-3 text-slate-400">Choose a folder containing MIDI files. Files in nested folders are included and upload automatically in small batches.</p>
@if(session('success'))<div class="mt-5 rounded-xl bg-emerald-400/10 p-4 text-emerald-200">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mt-5 rounded-xl bg-rose-400/10 p-4 text-rose-200">{{ $errors->first() }}</div>@endif
<section class="mt-8 rounded-2xl border border-white/10 bg-slate-900 p-6"><h2 class="text-lg font-semibold text-white">1. Select folder</h2><form id="midi-scan-form" method="POST" action="{{ route('admin.bulk-import.scan') }}" enctype="multipart/form-data" class="mt-4">@csrf<input id="midi-folder" type="file" name="midi_files[]" accept=".mid,.midi" webkitdirectory directory multiple required class="block w-full text-sm text-slate-300"><p id="file-count" class="mt-2 text-xs text-slate-500">No folder selected.</p><button id="scan-button" type="submit" class="mt-4 rounded-xl bg-cyan-400 px-5 py-3 font-bold text-slate-950">Upload & Scan Folder</button><p id="scan-progress" class="mt-2 text-sm text-slate-400" aria-live="polite"></p></form></section>
<section class="mt-8 rounded-2xl border border-white/10 bg-slate-900 p-6"><div class="flex flex-wrap justify-between gap-3"><h2 class="text-lg font-semibold text-white">2. Review and import</h2><div class="text-xs text-slate-300">Pending {{ $counts['pending']??0 }} · Imported {{ $counts['imported']??0 }} · Failed {{ $counts['failed']??0 }}</div></div><p class="mt-1 text-sm text-slate-400">Filename suggestions are not proof of original artist. Files whose MIDI structure cannot be read are still retained privately for manual review; imports remain drafts until reviewed.</p>
<div class="mt-5 grid gap-4 rounded-xl border border-white/10 bg-slate-950/70 p-4 md:grid-cols-2">
<div><label for="bulk-language" class="mb-2 block text-sm font-semibold text-slate-200">Apply language to all pending rows</label><select id="bulk-language" class="w-full rounded bg-slate-900 p-2 text-white"><option value="">Choose language to apply…</option><option value="si">Sinhala</option><option value="en">English</option><option value="hi">Hindi</option></select></div>
<div><label for="bulk-artist" class="mb-2 block text-sm font-semibold text-slate-200">Apply artist to all pending rows</label><select id="bulk-artist" class="w-full rounded bg-slate-900 p-2 text-white"><option value="">Choose artist to apply…</option>@foreach($artists as $artist)<option value="{{ $artist->id }}">{{ $artist->name }}</option>@endforeach</select></div>
<p class="text-xs text-slate-400 md:col-span-2">Use these controls to set every pending row at once. You can then change the language or artist separately on any song. Artist choices are limited to artists already in the SLmidi artists list.</p>
</div>
<form method="POST" action="{{ route('admin.bulk-import.import') }}" class="mt-5">@csrf<div class="overflow-x-auto"><table class="w-full min-w-[1050px] text-left text-sm"><thead class="text-xs uppercase text-slate-500"><tr><th class="p-2">Import</th><th class="p-2">Filename</th><th class="p-2">Song title</th><th class="p-2">Artist</th><th class="p-2">Language</th><th class="p-2">Match</th><th class="p-2">File note</th></tr></thead><tbody class="divide-y divide-white/5">
@forelse($items as $item)<tr><td class="p-2"><input type="checkbox" name="items[{{ $item->id }}][selected]" value="1" @disabled($item->status!=='pending')></td><td class="max-w-56 truncate p-2 text-slate-300">{{ $item->original_filename }}</td><td class="p-2"><input required name="items[{{ $item->id }}][title]" value="{{ $item->title }}" @disabled($item->status!=='pending') class="w-44 rounded bg-slate-950 p-2 text-white"></td><td class="p-2"><select name="items[{{ $item->id }}][artist_id]" data-artist-select @disabled($item->status!=='pending') class="w-48 rounded bg-slate-950 p-2 text-white"><option value="">Unknown / Not assigned</option>@foreach($artists as $artist)<option value="{{ $artist->id }}" @selected((string) old("items.{$item->id}.artist_id", $item->matched_artist_id)===(string) $artist->id)>{{ $artist->name }}</option>@endforeach</select></td><td class="p-2"><select name="items[{{ $item->id }}][language]" data-language-select @disabled($item->status!=='pending') class="rounded bg-slate-950 p-2 text-white"><option value="">Choose</option><option value="si" @selected(old("items.{$item->id}.language", $item->language)==="si")>Sinhala</option><option value="en" @selected(old("items.{$item->id}.language", $item->language)==="en")>English</option><option value="hi" @selected(old("items.{$item->id}.language", $item->language)==="hi")>Hindi</option></select></td><td class="p-2 text-xs text-slate-300">{{ $item->status }} · {{ $item->recognition_source }} · {{ $item->recognition_confidence }}</td><td class="max-w-64 p-2 text-xs text-amber-200">{{ $item->metadata_evidence ?: 'No embedded metadata found.' }}</td></tr>@empty<tr><td colspan="7" class="p-6 text-center text-slate-500">No scanned files.</td></tr>@endforelse</tbody></table></div><label class="mt-5 flex gap-3 text-sm text-slate-300"><input type="checkbox" name="rights_confirmed" value="1" required><span>I own or have permission to distribute the selected MIDI files.</span></label><button type="submit" class="mt-4 rounded-xl bg-cyan-400 px-5 py-3 font-bold text-slate-950">Import selected as drafts</button></form><div class="mt-5">{{ $items->links() }}</div></section></main></div>
<script>
(()=> {
 const bulkLanguage=document.getElementById('bulk-language');
 const bulkArtist=document.getElementById('bulk-artist');
 bulkLanguage?.addEventListener('change',()=>{
   if(!bulkLanguage.value)return;
   document.querySelectorAll('[data-language-select]:not(:disabled)').forEach(select=>{select.value=bulkLanguage.value;});
 });
 bulkArtist?.addEventListener('change',()=>{
   if(!bulkArtist.value)return;
   document.querySelectorAll('[data-artist-select]:not(:disabled)').forEach(select=>{select.value=bulkArtist.value;});
 });
 const input=document.getElementById('midi-folder');
 const form=document.getElementById('midi-scan-form');
 const count=document.getElementById('file-count');
 const progress=document.getElementById('scan-progress');
 const button=document.getElementById('scan-button');
 if(!input||!form||!button)return;
 let uploading=false;
 const midiFiles=()=>Array.from(input.files||[]).filter(file=>/\.(mid|midi)$/i.test(file.name));
 const showSelection=()=>{
   const files=midiFiles();
   count.textContent=files.length ? files.length+' MIDI file(s) selected.' : 'No MIDI files found in the selected folder.';
   return files;
 };
 async function uploadFiles(){
   if(uploading)return;
   const files=showSelection();
   if(!files.length){progress.textContent='Please choose a folder containing .mid or .midi files.';return;}
   uploading=true;input.disabled=true;button.disabled=true;button.textContent='Uploading…';
   const token=form.querySelector('input[name="_token"]').value;
   let scanned=0,duplicates=0;
   try{
     const batchSize=10;
     for(let i=0;i<files.length;i+=batchSize){
       const batch=files.slice(i,i+batchSize);
       const body=new FormData();
       body.append('_token',token);
       batch.forEach(file=>body.append('midi_files[]',file,file.name));
       progress.textContent='Uploading and scanning '+Math.min(i+batch.length,files.length)+' of '+files.length+' files…';
       const response=await fetch(form.action,{
         method:'POST',body,
         headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}
       });
       const contentType=response.headers.get('content-type')||'';
       let result=null;
       if(contentType.includes('application/json'))result=await response.json();
       if(!response.ok||!result||result.success!==true){
         const message=result?.message||(
           response.redirected ? 'Your admin session may have expired. Please sign in again and retry.' :
           'The server could not process this batch (HTTP '+response.status+').'
         );
         throw new Error(message);
       }
       scanned+=Number(result.scanned||0);
       duplicates+=Number(result.duplicates||0);
       progress.textContent='Processed '+Math.min(i+batch.length,files.length)+' of '+files.length+' files. '+scanned+' ready to review; '+duplicates+' duplicates skipped.';
     }
     progress.textContent='Upload complete. '+scanned+' file(s) scanned; '+duplicates+' duplicate(s) skipped. Loading review list…';
     window.location.reload();
   }catch(error){
     progress.textContent='Upload stopped: '+(error?.message||'Unknown error')+' Select the folder again or press Retry.';
     uploading=false;input.disabled=false;button.disabled=false;button.textContent='Retry Upload & Scan';
   }
 }
 input.addEventListener('change',()=>{
   const files=showSelection();
   if(files.length)uploadFiles();
   else progress.textContent='No supported MIDI files were found. Choose a folder containing .mid or .midi files.';
 });
 form.addEventListener('submit',event=>{event.preventDefault();uploadFiles();});
})();
</script>
@endsection