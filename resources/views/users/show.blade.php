<x-app-layout>
    <x-slot name="header">User accounts</x-slot>
    <a class="back-link" href="{{ route('users.index') }}"><x-icon name="arrow-left" />Back to user accounts</a>
    <div class="page-intro"><div><p class="eyebrow">A CLOSER LOOK</p><h1 class="page-title">User account details</h1><p class="page-description">The information behind this record.</p></div><a class="btn btn-primary" href="{{ route('users.edit', $user) }}"><x-icon name="edit" />Edit user account</a></div>
    <section class="panel detail-panel"><div class="detail-person"><span class="person-avatar person-avatar-large">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><div><h2>{{ $user->name }}</h2><p>{{ $user->email }}</p></div><span class="badge badge-orange">ID #{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</span></div><div class="panel-body"><dl class="detail-grid">
        <div class="detail-item"><dt class="detail-label"><x-icon name="users" />Full name</dt><dd class="detail-value">{{ $user->name }}</dd></div>
        <div class="detail-item"><dt class="detail-label"><x-icon name="mail" />Email address</dt><dd class="detail-value">{{ $user->email }}</dd></div>

        <div class="detail-item"><dt class="detail-label"><x-icon name="calendar" />Date added</dt><dd class="detail-value">{{ $user->created_at->format('M d, Y') }}</dd></div>
        <div class="detail-item"><dt class="detail-label"><x-icon name="clock" />Last updated</dt><dd class="detail-value">{{ $user->updated_at->format('M d, Y') }}</dd></div>
    </dl></div></section>
</x-app-layout>
