@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="min-h-screen">
 <header class="border-b border-white/10 bg-slate-900/80"><div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">
  <a href="{{ route('home') }}" class="text-2xl font-black tracking-tight text-white">SL<span class="text-cyan-400">midi</span></a>
  <div class="flex items-center gap-4"><span class="hidden text-sm text-slate-400 sm:inline">{{ auth()->user()->name }}</span><form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="rounded-lg border border-white/10 px-4 py-2 text-sm font-semibold text-slate-200 transition hover:border-rose-400/50 hover:text-rose-300">Sign out</button></form></div>
 </div></header>
 <main class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
  <p class="text-xs font-bold uppercase tracking-[0.22em] text-cyan-300">Administration</p>
  <h1 class="mt-3 text-3xl font-bold text-white sm:text-4xl">Welcome, {{ auth()->user()->name }}</h1>
  <p class="mt-3 max-w-2xl text-slate-400">Your SLmidi administrator area is ready. Catalogue management will be added in the next development phase.</p>
  <section class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-label="Administration overview">
   <div class="rounded-2xl border border-white/10 bg-slate-900 p-6"><div class="text-sm font-medium text-slate-400">Administrator account</div><div class="mt-3 break-all text-lg font-semibold text-white">{{ auth()->user()->email }}</div><div class="mt-4 inline-flex rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300">Authenticated</div></div>
   <div class="rounded-2xl border border-white/10 bg-slate-900 p-6"><div class="text-sm font-medium text-slate-400">Music catalogue</div><div class="mt-3 text-lg font-semibold text-white">Coming in Phase 4</div><p class="mt-2 text-sm text-slate-500">Category and music management.</p></div>
   <div class="rounded-2xl border border-white/10 bg-slate-900 p-6"><div class="text-sm font-medium text-slate-400">File management</div><div class="mt-3 text-lg font-semibold text-white">Coming in Phase 5</div><p class="mt-2 text-sm text-slate-500">Secure MIDI upload and downloads.</p></div>
  </section>
 </main>
</div>
@endsection
