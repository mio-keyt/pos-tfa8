<x-app-layout>
    <x-slot name="header">Customers</x-slot>
    <a class="back-link" href="{{ route('customers.index') }}"><x-icon name="arrow-left" />Back to customers</a>
    <div class="page-intro"><div><p class="eyebrow">A CLOSER LOOK</p><h1 class="page-title">Customer details</h1><p class="page-description">The information behind this record.</p></div><a class="btn btn-primary" href="{{ route('customers.edit', $customer) }}"><x-icon name="edit" />Edit customer</a></div>
    <section class="panel detail-panel"><div class="detail-person"><span class="person-avatar person-avatar-large">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</span><div><h2>{{ $customer->name }}</h2><p>{{ $customer->email }}</p></div><span class="badge badge-orange">ID #{{ str_pad($customer->id, 3, '0', STR_PAD_LEFT) }}</span></div><div class="panel-body"><dl class="detail-grid">
        <div class="detail-item"><dt class="detail-label"><x-icon name="customers" />Full name</dt><dd class="detail-value">{{ $customer->name }}</dd></div>
        <div class="detail-item"><dt class="detail-label"><x-icon name="mail" />Email address</dt><dd class="detail-value">{{ $customer->email }}</dd></div>

<div class="detail-item"><dt class="detail-label"><x-icon name="phone" />Phone number</dt><dd class="detail-value">{{ $customer->phone ?: 'Not provided' }}</dd></div>
<div class="detail-item field-full"><dt class="detail-label"><x-icon name="pin" />Address</dt><dd class="detail-value preserve-lines">{{ $customer->address ?: 'Not provided' }}</dd></div>

        <div class="detail-item"><dt class="detail-label"><x-icon name="calendar" />Date added</dt><dd class="detail-value">{{ $customer->created_at->format('M d, Y') }}</dd></div>
        <div class="detail-item"><dt class="detail-label"><x-icon name="clock" />Last updated</dt><dd class="detail-value">{{ $customer->updated_at->format('M d, Y') }}</dd></div>
    </dl></div></section>
</x-app-layout>
