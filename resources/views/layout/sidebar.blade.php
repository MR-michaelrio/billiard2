@php
    $siteName = $siteName ?? 'Nimbus';
    $u = Auth::user();
    $initial = strtoupper(mb_substr($u->name ?? ($u->email ?? 'A'), 0, 1));
@endphp
<aside class="nx-sidebar" id="nxSidebar">
    <a href="{{ url('/') }}" class="nx-brand">
        <span class="nx-logo"><i class="fas fa-cube"></i></span>
        <span>
            <b>{{ $siteName }}</b>
            <span>Admin Dashboard</span>
        </span>
    </a>

    <div class="nx-navlabel">Menu</div>
    <ul class="nx-nav">
        <li>
            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- Menu dinamis sesuai akses tiap user --}}
        @foreach(config('menu.items') as $key => $item)
            @if($u->canSeeMenu($key))
                @php
                    $href = isset($item['route']) ? route($item['route']) : url($item['url']);
                    $active = isset($item['route']) ? request()->routeIs($item['route']) : request()->is(ltrim($item['url'], '/'));
                @endphp
                <li>
                    <a href="{{ $href }}" class="{{ $active ? 'active' : '' }}">
                        @if(!empty($item['material']))
                            <i class="material-symbols-outlined">{{ $item['icon'] }}</i>
                        @else
                            <i class="{{ $item['icon'] }}"></i>
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endif
        @endforeach
    </ul>

    {{-- Khusus admin: grup Pengaturan --}}
    @if($u->role === 'admin')
        <div class="nx-navlabel">Sistem</div>
        <ul class="nx-nav">
            <li>
                <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.index') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i><span>Pengaturan Umum</span>
                </a>
            </li>
            <li>
                <a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.index') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i><span>Role</span>
                </a>
            </li>
            <li>
                <a href="{{ route('users.access') }}" class="{{ request()->routeIs('users.access') ? 'active' : '' }}">
                    <i class="fas fa-user-lock"></i><span>Akses Menu</span>
                </a>
            </li>
        </ul>
    @endif

    <div class="nx-userbox">
        <div class="nx-av">{{ $initial }}</div>
        <div>
            <b>{{ $u->name ?? 'Pengguna' }}</b>
            <small>{{ ucfirst($u->role ?? 'user') }}</small>
        </div>
    </div>
    <div class="nx-logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Keluar</button>
        </form>
    </div>
</aside>
