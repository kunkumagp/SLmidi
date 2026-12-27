@extends('layouts.admin')
@section('title', 'Administrator login')
@section('content')
<div class="flex min-h-screen items-center justify-center px-5 py-12">
 <div class="w-full max-w-md">
  <a href="{{ route('home') }}" class="mb-8 inline-flex text-2xl font-black tracking-tight text-white">SL<span class="text-cyan-400">midi</span></a>
  <div class="rounded-3xl border border-white/10 bg-slate-900 p-8 shadow-2xl shadow-black/30 sm:p-10">
   <p class="mb-2 text-xs font-bold uppercase tracking-[0.22em] text-cyan-300">Secure area</p>
   <h1 class="text-3xl font-bold text-white">Admin sign in</h1>
   <p class="mt-2 text-sm leading-6 text-slate-400">Sign in with your SLmidi administrator account.</p>
   @if ($errors->any())
    <div role="alert" class="mt-6 rounded-xl border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
     <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
   @endif
   <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
    @csrf
    <div><label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white outline-none transition placeholder:text-slate-600 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20" placeholder="admin@example.com"></div>
    <div><label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label><input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white outline-none transition placeholder:text-slate-600 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20" placeholder="Enter your password"></div>
    <button type="submit" class="w-full rounded-xl bg-cyan-400 px-5 py-3.5 font-bold text-slate-950 transition hover:bg-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-200 focus:ring-offset-2 focus:ring-offset-slate-900">Sign in securely</button>
   </form>
   <a href="{{ route('home') }}" class="mt-6 inline-flex text-sm text-slate-400 transition hover:text-cyan-300">← Back to SLmidi</a>
  </div>
  <p class="mt-6 text-center text-xs text-slate-600">Administrator access only · SLmidi</p>
 </div>
</div>
@endsection
