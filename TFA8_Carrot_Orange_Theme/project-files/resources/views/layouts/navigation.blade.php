<aside class="sidebar" aria-label="Workspace navigation">
    <a class="sidebar-brand" href="{{ route('dashboard') }}" aria-label="Carrot POS home">
        <span class="brand-mark"><x-carrot-mark /></span>
        <span><span class="brand-text">carrot<span>pos</span></span><span class="brand-caption">A FRESH WAY TO MANAGE</span></span>
    </a>
    <div class="sidebar-label">WORKSPACE</div>
    <nav class="side-nav" aria-label="Main navigation">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif><span class="nav-icon"><x-icon name="grid" /></span><span>Overview</span></a>
        <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'is-active' : '' }}" @if(request()->routeIs('customers.*')) aria-current="page" @endif><span class="nav-icon"><x-icon name="customers" /></span><span>Customers</span></a>
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'is-active' : '' }}" @if(request()->routeIs('users.*')) aria-current="page" @endif><span class="nav-icon"><x-icon name="users" /></span><span>User accounts</span></a>
    </nav>
    <div class="sidebar-label sidebar-settings-label">ACCOUNT</div>
    <nav class="side-nav" aria-label="Account navigation">
        <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'is-active' : '' }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif><span class="nav-icon"><x-icon name="settings" /></span><span>Profile settings</span></a>
    </nav>
    <div class="sidebar-bottom">
        <div class="sidebar-note"><span class="sidebar-note-icon"><x-icon name="sparkles" /></span><p>A little organization.<br><strong>Room for more growth.</strong></p></div>
        <div class="sidebar-user">
            <span class="user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <div class="user-info"><strong>{{ auth()->user()->name }}</strong><span>My workspace</span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="logout-button" aria-label="Log out" title="Log out"><x-icon name="logout" /></button></form>
        </div>
    </div>
</aside>
