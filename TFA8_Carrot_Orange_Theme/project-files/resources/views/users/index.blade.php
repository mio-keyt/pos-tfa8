<x-app-layout>
    <x-slot name="header">User accounts</x-slot>
    <div class="page-intro"><div><p class="eyebrow">YOUR WORKSPACE, CONNECTED</p><h1 class="page-title">User accounts</h1><p class="page-description">Manage the people who can access your workspace.</p></div><a class="btn btn-primary" href="{{ route('users.create') }}"><x-icon name="plus" />Add user account</a></div>
    <x-notice />
    <section class="panel">
        <div class="panel-header"><div class="panel-heading-row"><h2 class="panel-title">All user accounts</h2><span class="badge badge-orange">{{ $users->total() }} total</span></div><span class="panel-description">Your records, neatly in one place.</span></div>
        <div class="table-wrap"><table class="data-table"><caption class="sr-only">User accounts management</caption><thead><tr><th scope="col">User account</th><th scope="col">Account ID</th><th scope="col">Date added</th><th scope="col" class="actions-heading">Actions</th></tr></thead><tbody>
            @forelse ($users as $user)
                <tr><td><div class="person-cell"><span class="person-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><div><p class="person-name">{{ $user->name }}</p><p class="person-email">{{ $user->email }}</p></div></div></td><td class="muted-cell">#{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td><td class="date-cell">{{ $user->created_at->format('M d, Y') }}</td><td><div class="row-actions">
                    <a class="icon-button" href="{{ route('users.show', $user) }}" aria-label="View {{ $user->name }}" title="View details"><x-icon name="eye" /></a>
                    <a class="icon-button" href="{{ route('users.edit', $user) }}" aria-label="Edit {{ $user->name }}" title="Edit record"><x-icon name="edit" /></a>
                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user account? This cannot be undone.');">@csrf @method('DELETE')<button type="submit" class="icon-button is-danger" aria-label="Delete {{ $user->name }}" title="Delete record"><x-icon name="trash" /></button></form>
                </div></td></tr>
            @empty
                <tr><td colspan="4"><div class="empty-state"><span class="empty-icon"><x-icon name="users" /></span><h3>No user accounts just yet.</h3><p>Add your first user account to get started.</p><a class="btn btn-primary btn-sm" href="{{ route('users.create') }}"><x-icon name="plus" />Add user account</a></div></td></tr>
            @endforelse
        </tbody></table></div>
        <x-record-pagination :paginator="$users" />
    </section>
</x-app-layout>
