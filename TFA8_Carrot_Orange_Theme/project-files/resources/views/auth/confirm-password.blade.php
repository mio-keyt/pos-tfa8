<x-guest-layout>
    <p class="auth-eyebrow">A quick check</p>
    <h1 class="auth-title">Confirm it's you.</h1>
    <p class="auth-description">Please confirm your password before continuing.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="auth-form">
        @csrf

        <div class="field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" placeholder="Enter your password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button>Confirm password</x-primary-button>
    </form>
</x-guest-layout>
