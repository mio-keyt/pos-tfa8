<x-app-layout>
    <x-slot name="header">Profile settings</x-slot>
    <div class="page-intro"><div><p class="eyebrow">MAKE YOURSELF AT HOME</p><h1 class="page-title">Your profile</h1><p class="page-description">Keep your personal details and account security up to date.</p></div></div>
    <div class="profile-grid">
        <section class="panel"><div class="panel-body legacy-content">@include('profile.partials.update-profile-information-form')</div></section>
        <section class="panel"><div class="panel-body legacy-content">@include('profile.partials.update-password-form')</div></section>
        <section class="panel profile-danger-panel"><div class="panel-body legacy-content">@include('profile.partials.delete-user-form')</div></section>
    </div>
</x-app-layout>
