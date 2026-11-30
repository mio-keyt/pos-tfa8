<div class="field">
    <label class="form-label" for="name">Full name <span aria-hidden="true">*</span></label>
    <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required>
    <x-input-error :messages="$errors->get('name')" />
</div>
<div class="field">
    <label class="form-label" for="email">Email address <span aria-hidden="true">*</span></label>
    <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $user->email) }}" maxlength="255" autocomplete="email" required>
    <x-input-error :messages="$errors->get('email')" />
</div>
<div class="field field-full"><div class="form-section-heading">Account security</div>@if ($user->exists)<p class="form-hint" id="password-help">Leave both password fields blank to keep the current password.</p>@else<p class="form-hint" id="password-help">Use at least 8 characters and confirm your password below.</p>@endif</div>
<div class="field">
    <label class="form-label" for="password">{{ $user->exists ? 'New password' : 'Password' }} @if (! $user->exists)<span aria-hidden="true">*</span>@endif</label>
    <input id="password" name="password" type="password" class="form-input" autocomplete="new-password" aria-describedby="password-help" @required(! $user->exists)>
    <x-input-error :messages="$errors->get('password')" />
</div>
<div class="field">
    <label class="form-label" for="password_confirmation">Confirm password @if (! $user->exists)<span aria-hidden="true">*</span>@endif</label>
    <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password" @required(! $user->exists)>
</div>
