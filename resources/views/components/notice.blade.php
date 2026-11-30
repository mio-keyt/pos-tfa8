@if (session('status'))
    <div role="status" class="notice"><x-icon name="check" /><span>{{ session('status') }}</span></div>
@endif
