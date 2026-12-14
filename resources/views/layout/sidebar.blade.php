<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/" class="brand-link">
      <span class="brand-text font-weight-light">{{ $siteName ?? 'Billiard' }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

          {{-- Menu dinamis sesuai akses tiap user (diatur admin via Kelola Akses Menu) --}}
          @foreach(config('menu.items') as $key => $item)
            @if(Auth::user()->canSeeMenu($key))
            <li class="nav-item menu-open">
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ isset($item['route']) ? route($item['route']) : url($item['url']) }}" class="nav-link">
                    @if(!empty($item['material']))
                      <i class="nav-icon material-symbols-outlined">{{ $item['icon'] }}</i>
                    @else
                      <i class="nav-icon {{ $item['icon'] }}"></i>
                    @endif
                    <p>{{ $item['label'] }}</p>
                  </a>
                </li>
              </ul>
            </li>
            @endif
          @endforeach

          {{-- Khusus admin: satu grup Pengaturan (umum, role, akses menu) --}}
          @if(Auth::user()->role === 'admin')
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-cog"></i>
              <p>
                Pengaturan
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('settings.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Umum (Nama Website)</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('roles.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Role</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('users.access') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Akses Menu</p>
                </a>
              </li>
            </ul>
          </li>
          @endif

          {{-- Logout --}}
          <li class="nav-item menu-open">
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger" type="submit">Logout</button>
                </form>
              </li>
            </ul>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
