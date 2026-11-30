<x-app-layout>
    <x-slot name="header">User accounts</x-slot>
    <a class="back-link" href="{{ route('users.index') }}"><x-icon name="arrow-left" />Back to user accounts</a>
    <div class="page-intro"><div><p class="eyebrow">THE DETAILS THAT MATTER</p><h1 class="page-title">Edit user account</h1><p class="page-description">Update this user account's information below.</p></div></div>
    <div class="form-layout"><section class="panel form-panel"><div class="panel-header"><div><h2 class="panel-title">User account information</h2><p class="panel-description">Fields marked with an asterisk are required.</p></div><span class="stat-icon is-orange"><x-icon name="users" /></span></div><div class="panel-body">
        <form method="POST" action="{{ route('users.update', $user) }}">@csrf @method('PUT')
            <div class="form-grid">@include('users._form')</div>
            <div class="form-footer"><a class="btn btn-secondary" href="{{ route('users.index') }}">Cancel</a><button class="btn btn-primary" type="submit"><x-icon name="check" />Save user account</button></div>
        </form>
    </div></section><aside class="form-aside"><span class="form-aside-icon"><x-icon name="shield" /></span><h2>A place for every detail.</h2><p>Use a unique email address and a password that is hard to guess.</p><div class="form-aside-divider"></div><p class="form-hint">Review the information before saving. You can edit it again at any time.</p></aside></div>
</x-app-layout>
