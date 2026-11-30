<x-app-layout>
    <x-slot name="header">Customers</x-slot>
    <div class="page-intro"><div><p class="eyebrow">YOUR WORKSPACE, CONNECTED</p><h1 class="page-title">Customers</h1><p class="page-description">Keep your customer connections organized.</p></div><a class="btn btn-primary" href="{{ route('customers.create') }}"><x-icon name="plus" />Add customer</a></div>
    <x-notice />
    <section class="panel">
        <div class="panel-header"><div class="panel-heading-row"><h2 class="panel-title">All customers</h2><span class="badge badge-orange">{{ $customers->total() }} total</span></div><span class="panel-description">Your records, neatly in one place.</span></div>
        <div class="table-wrap"><table class="data-table"><caption class="sr-only">Customers management</caption><thead><tr><th scope="col">Customer</th><th scope="col">Contact number</th><th scope="col">Date added</th><th scope="col" class="actions-heading">Actions</th></tr></thead><tbody>
            @forelse ($customers as $customer)
                <tr><td><div class="person-cell"><span class="person-avatar">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</span><div><p class="person-name">{{ $customer->name }}</p><p class="person-email">{{ $customer->email }}</p></div></div></td><td class="muted-cell">{{ $customer->phone ?: 'Not provided' }}</td><td class="date-cell">{{ $customer->created_at->format('M d, Y') }}</td><td><div class="row-actions">
                    <a class="icon-button" href="{{ route('customers.show', $customer) }}" aria-label="View {{ $customer->name }}" title="View details"><x-icon name="eye" /></a>
                    <a class="icon-button" href="{{ route('customers.edit', $customer) }}" aria-label="Edit {{ $customer->name }}" title="Edit record"><x-icon name="edit" /></a>
                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer? This cannot be undone.');">@csrf @method('DELETE')<button type="submit" class="icon-button is-danger" aria-label="Delete {{ $customer->name }}" title="Delete record"><x-icon name="trash" /></button></form>
                </div></td></tr>
            @empty
                <tr><td colspan="4"><div class="empty-state"><span class="empty-icon"><x-icon name="customers" /></span><h3>No customers just yet.</h3><p>Add your first customer to get started.</p><a class="btn btn-primary btn-sm" href="{{ route('customers.create') }}"><x-icon name="plus" />Add customer</a></div></td></tr>
            @endforelse
        </tbody></table></div>
        <x-record-pagination :paginator="$customers" />
    </section>
</x-app-layout>
