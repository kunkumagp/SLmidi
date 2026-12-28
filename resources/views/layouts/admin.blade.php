<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="SLmidi administration"><meta name="theme-color" content="#0f172a">
<title>@yield('title', 'Admin') — SLmidi</title>
<link rel="icon" href="{{ asset('images/favicon.ico') }}?v=2" sizes="any">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">@yield('content')</body>
</html>
