@props(['name' => 'grid'])
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
    @case('grid')
        <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
        @break
    @case('customers')
        <circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4v2"/>
        @break
    @case('users')
        <rect x="4" y="3" width="16" height="18" rx="3"/><circle cx="12" cy="9" r="2.5"/><path d="M8 17a4 4 0 0 1 8 0"/>
        @break
    @case('plus')
        <path d="M12 5v14M5 12h14"/>
        @break
    @case('arrow-right')
        <path d="M4 12h16m-6-6 6 6-6 6"/>
        @break
    @case('arrow-left')
        <path d="M20 12H4m6-6-6 6 6 6"/>
        @break
    @case('arrow-up-right')
        <path d="M6 18 18 6M6 6h12v12"/>
        @break
    @case('chevron-right')
        <path d="m9 5 7 7-7 7"/>
        @break
    @case('chevron-left')
        <path d="m15 5-7 7 7 7"/>
        @break
    @case('logout')
        <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4m6-14 5 7-5 7m-5-7h10"/>
        @break
    @case('settings')
        <path d="m10 3-.6 2.2-2 .9L5.2 5 3 8.8l1.7 1.5v2.3L3 14l2.2 4 2.2-.8 2 .9L10 21h4l.6-2.8 2-.9 2.2.8L21 14l-1.7-1.4v-2.3L21 8.8 18.8 5l-2.2 1.1-2-.9L14 3z"/><circle cx="12" cy="12" r="3"/>
        @break
    @case('check')
        <path d="m5 12 4 4L19 6"/>
        @break
    @case('mail')
        <rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/>
        @break
    @case('phone')
        <path d="m7 3 3 5-2 2a13 13 0 0 0 6 6l2-2 5 3-1 4C11 22 2 13 3 4z"/>
        @break
    @case('pin')
        <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/>
        @break
    @case('edit')
        <path d="m15 5 4 4M4 20l5-1L20 8a2.8 2.8 0 0 0-4-4L5 15z"/>
        @break
    @case('trash')
        <path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/>
        @break
    @case('eye')
        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
        @break
    @case('calendar')
        <rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 11h18m-13 4h2m4 0h2m-8 3h2"/>
        @break
    @case('shield')
        <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6z"/><path d="m8 12 3 3 5-6"/>
        @break
    @case('sparkles')
        <path d="m12 3 2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5zM20 2v4m-2-2h4"/>
        @break
    @case('clock')
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
        @break
    @case('receipt')
        <path d="M5 3h14v18l-3-2-4 2-4-2-3 2zM9 8h6m-6 4h6m-6 4h3"/>
        @break
    @default
        <circle cx="12" cy="12" r="9"/>
@endswitch
</svg>
