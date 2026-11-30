<x-app-layout>
    <x-slot name="header">Customers</x-slot>
    <a class="back-link" href="{{ route('customers.index') }}"><x-icon name="arrow-left" />Back to customers</a>
    <div class="page-intro"><div><p class="eyebrow">THE DETAILS THAT MATTER</p><h1 class="page-title">Edit customer</h1><p class="page-description">Update this customer's information below.</p></div></div>
    <div class="form-layout"><section class="panel form-panel"><div class="panel-header"><div><h2 class="panel-title">Customer information</h2><p class="panel-description">Fields marked with an asterisk are required.</p></div><span class="stat-icon is-orange"><x-icon name="customers" /></span></div><div class="panel-body">
        <form method="POST" action="{{ route('customers.update', $customer) }}">@csrf @method('PUT')
            <div class="form-grid">@include('customers._form')</div>
            <div class="form-footer"><a class="btn btn-secondary" href="{{ route('customers.index') }}">Cancel</a><button class="btn btn-primary" type="submit"><x-icon name="check" />Save customer</button></div>
        </form>
    </div></section><aside class="form-aside"><span class="form-aside-icon"><x-icon name="shield" /></span><h2>A place for every detail.</h2><p>Keep contact details accurate so your customer records stay useful.</p><div class="form-aside-divider"></div><p class="form-hint">Review the information before saving. You can edit it again at any time.</p></aside></div>
</x-app-layout>
