<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ed7623">
    <title>Welcome · Carrot POS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/carrot-theme.css') }}?v=1">
</head>
<body class="carrot-theme">
    <div class="auth-shell">
        <aside class="auth-art" aria-label="About Carrot POS">
            <div class="auth-art-inner">
                <a class="auth-brand" href="{{ url('/') }}"><span class="brand-mark"><x-carrot-mark /></span><span class="brand-text">carrot<span>pos</span></span></a>
                <div class="auth-illustration" aria-hidden="true">
                    <div class="illustration-orbit orbit-one"></div><div class="illustration-orbit orbit-two"></div>
                    <div class="illustration-leaf leaf-one"></div><div class="illustration-leaf leaf-two"></div>
                    <div class="illustration-window">
                        <div class="illustration-window-top"><span></span><span></span><span></span></div>
                        <div class="illustration-window-body">
                            <div class="illustration-greeting"></div><div class="illustration-subline"></div>
                            <div class="illustration-metrics"><div><x-icon name="customers" /><i></i><b></b></div><div><x-icon name="users" /><i></i><b></b></div></div>
                            <div class="illustration-row"><span></span><i></i><b></b></div><div class="illustration-row"><span></span><i></i><b></b></div><div class="illustration-row"><span></span><i></i><b></b></div>
                        </div>
                    </div>
                    <div class="illustration-badge"><x-icon name="check" /><span>Everything in its place</span></div>
                    <div class="illustration-carrot"><x-carrot-mark /></div>
                </div>
                <div><p class="auth-eyebrow">MEET YOUR NEW WORKSPACE</p><h1 class="auth-art-title">Good things<br>grow here.</h1><p class="auth-art-copy">Your customers, your team, and a clearer view of your day. All in one simple workspace.</p></div>
                <div class="auth-art-footer"><span>Carrot POS</span><span>Made for your everyday.</span></div>
            </div>
        </aside>
        <main class="auth-main">
            <a class="mobile-brand" href="{{ url('/') }}"><span class="brand-mark"><x-carrot-mark /></span><span class="brand-text">carrot<span>pos</span></span></a>
            <div class="auth-card">{{ $slot }}</div>
            <p class="auth-bottom-note"><x-icon name="shield" /> A secure space for your business.</p>
        </main>
    </div>
</body>
</html>
