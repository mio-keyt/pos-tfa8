<x-guest-layout>
    <p class="auth-eyebrow">A little order. A lot of possibility.</p>
    <h1 class="auth-title">Welcome back.</h1>
    <p class="auth-description">Sign in to keep your customers and team organized.</p>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div class="field">
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="you@example.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="remember-row">
            <label for="remember_me" class="remember-label">
                <input id="remember_me" type="checkbox" name="remember" class="checkbox" @checked(old('remember'))>
                <span>Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="quiet-link">Forgot password?</a>
            @endif
        </div>

        <x-primary-button>
            Sign in
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" /></svg>
        </x-primary-button>
    </form>

    @if (Route::has('register'))
        <p class="auth-links">New around here? <a href="{{ route('register') }}">Create an account</a></p>
    @endif
</x-guest-layout>
