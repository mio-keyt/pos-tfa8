<x-guest-layout>
    <p class="auth-eyebrow">One last step</p>
    <h1 class="auth-title">Check your inbox.</h1>
    <p class="auth-description">Follow the verification link in your email to finish setting up your account. If you need a new link, we can send another.</p>

    @if (session('status') === 'verification-link-sent')
        <div class="notice" role="status">A new verification link has been sent to your email address.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="auth-form">
        @csrf
        <x-primary-button>Resend verification email</x-primary-button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="auth-links">
        @csrf
        <button type="submit" class="quiet-link">Log out</button>
    </form>
</x-guest-layout>
