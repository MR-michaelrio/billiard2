@include('layout.header')
@include('layout.sidebar')

<div class="nx-main">
    <!-- Topbar -->
    <header class="nx-topbar">
        <button class="nx-burger" type="button" onclick="document.getElementById('nxSidebar').classList.toggle('nx-open')">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <h1>@yield('page_title', 'Dashboard')</h1>
            @hasSection('page_subtitle')
                <div class="nx-sub">@yield('page_subtitle')</div>
            @endif
        </div>
        <div class="nx-right">
            <a href="{{ url('/') }}" class="nx-chip"><i class="fas fa-home"></i> Beranda</a>
        </div>
    </header>

    <!-- Loading Spinner -->
    <div id="loading" style="display: none;">
        <div class="spinner"></div>
    </div>

    <!-- Konten -->
    <main class="nx-content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>
</div>

@include('layout.footer')
