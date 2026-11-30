<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ed7623">
    <title>Carrot POS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/carrot-theme.css') }}?v=1">
</head>
<body class="carrot-theme">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="app-shell">
        @include('layouts.navigation')
        <div class="main-shell">
            <header class="topbar">
                <div class="topbar-heading">
                    <div class="topbar-eyebrow">YOUR WORKSPACE</div>
                    <div class="topbar-title">{{ $header ?? 'Overview' }}</div>
                </div>
                <div class="topbar-actions">
                    <span class="topbar-date"><x-icon name="calendar" />{{ now()->timezone('Asia/Manila')->format('M j, Y') }}</span>
                    <a class="user-avatar topbar-avatar" href="{{ route('profile.edit') }}" aria-label="Open your profile">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</a>
                </div>
            </header>
            <main id="main-content" class="content-wrap">{{ $slot }}</main>
            <footer class="workspace-footer"><span>Carrot POS</span><span>Your business, a little more organized.</span></footer>
        </div>
    </div>
</body>
</html>
