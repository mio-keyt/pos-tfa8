<x-app-layout>
    <x-slot name="header">Overview</x-slot>
    <div class="page-intro">
        <div><p class="eyebrow">LET'S MAKE TODAY A GOOD ONE</p><h1 class="page-title">Hello, {{ explode(' ', trim(auth()->user()->name))[0] }}<span class="greeting-dot">.</span></h1><p class="page-description">Here's a fresh look at your workspace.</p></div>
        <a class="btn btn-primary" href="{{ route('customers.create') }}"><x-icon name="plus" />Add customer</a>
    </div>
    <x-notice />
    <div class="stats-grid">
        <a class="stat-card" href="{{ route('customers.index') }}"><div class="stat-top"><span class="stat-icon is-orange"><x-icon name="customers" /></span><x-icon name="arrow-up-right" class="stat-arrow" /></div><p class="stat-label">Total customers</p><p class="stat-value">{{ number_format($customerCount) }}</p><p class="stat-caption">The people behind your business</p></a>
        <a class="stat-card" href="{{ route('users.index') }}"><div class="stat-top"><span class="stat-icon is-peach"><x-icon name="users" /></span><x-icon name="arrow-up-right" class="stat-arrow" /></div><p class="stat-label">User accounts</p><p class="stat-value">{{ number_format($userCount) }}</p><p class="stat-caption">Your registered workspace accounts</p></a>
        <div class="stat-card stat-card-accent"><div class="stat-top"><span class="stat-icon is-green"><x-icon name="receipt" /></span><span class="badge badge-neutral">At a glance</span></div><p class="stat-label">All records</p><p class="stat-value">{{ number_format($customerCount + $userCount) }}</p><p class="stat-caption">Customers and user accounts combined</p></div>
    </div>
    <div class="dashboard-grid">
        <section class="panel">
            <div class="panel-header"><div><h2 class="panel-title">Latest customers</h2><p class="panel-description">Your most recently added connections.</p></div><a class="panel-link" href="{{ route('customers.index') }}">View all<x-icon name="arrow-right" /></a></div>
            <div class="table-wrap"><table class="data-table"><caption class="sr-only">Latest customer records</caption><thead><tr><th scope="col">Customer</th><th scope="col">Added</th><th scope="col"><span class="sr-only">Open record</span></th></tr></thead><tbody>
                @forelse ($recentCustomers as $customer)
                    <tr><td><div class="person-cell"><span class="person-avatar">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</span><div><p class="person-name">{{ $customer->name }}</p><p class="person-email">{{ $customer->email }}</p></div></div></td><td class="date-cell">{{ $customer->created_at->format('M d, Y') }}</td><td><a class="icon-button" href="{{ route('customers.show', $customer) }}" aria-label="View {{ $customer->name }}"><x-icon name="arrow-up-right" /></a></td></tr>
                @empty
                    <tr><td colspan="3"><div class="empty-state"><span class="empty-icon"><x-icon name="customers" /></span><h3>Your first connection starts here.</h3><p>Add a customer to start organizing your records.</p><a class="btn btn-primary btn-sm" href="{{ route('customers.create') }}"><x-icon name="plus" />Add customer</a></div></td></tr>
                @endforelse
            </tbody></table></div>
        </section>
        <div class="dashboard-side">
            <section class="panel"><div class="panel-header"><div><h2 class="panel-title">Quick actions</h2><p class="panel-description">A shortcut to your next task.</p></div></div><div class="quick-actions">
                <a class="quick-action" href="{{ route('customers.create') }}"><span class="quick-action-icon"><x-icon name="customers" /></span><span><strong>Add a customer</strong><small>Create a new customer record</small></span><x-icon name="chevron-right" /></a>
                <a class="quick-action" href="{{ route('users.create') }}"><span class="quick-action-icon"><x-icon name="users" /></span><span><strong>Create an account</strong><small>Give someone workspace access</small></span><x-icon name="chevron-right" /></a>
                <a class="quick-action" href="{{ route('profile.edit') }}"><span class="quick-action-icon"><x-icon name="settings" /></span><span><strong>Update your profile</strong><small>Keep your details up to date</small></span><x-icon name="chevron-right" /></a>
            </div></section>
            <section class="workspace-note"><span class="workspace-note-symbol"><x-carrot-mark /></span><p class="eyebrow">A LITTLE MORE ORGANIZED</p><h2>More room for<br>what matters.</h2><p>Keep your records up to date, and make the next task a little easier.</p><a href="{{ route('customers.index') }}" class="panel-link">Manage customers<x-icon name="arrow-right" /></a></section>
        </div>
    </div>
</x-app-layout>
