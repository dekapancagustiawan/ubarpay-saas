<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard')</title>

  {{-- Bootstrap 5 --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  {{-- Bootstrap Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <script src="//unpkg.com/alpinejs" defer></script>

  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 240px;
      min-height: 100vh;
      background: #212529;
      color: white;
    }
    .sidebar a {
      color: #adb5bd;
      text-decoration: none;
      display: block;
      padding: 10px 15px;
      border-radius: 4px;
    }
    .sidebar a.active, .sidebar a:hover {
      background-color: #495057;
      color: #fff;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar p-3">
      <h4 class="text-white mb-4">Admin Panel</h4>
      <ul class="nav flex-column">
        @foreach ($menus as $menu)
          @if ($menu->is_active)
            <li class="mb-2">
              @if ($menu->children->count() > 0)
                {{-- Menu dengan Submenu --}}
                <div class="fw-bold mb-1">
                  <i class="{{ $menu->icon ?? 'bi bi-folder' }}"></i> {{ $menu->title }}
                </div>
                <ul class="nav flex-column ms-3">
                  @foreach ($menu->children as $child)
                    @if ($child->is_active)
                      @php
                          $link = '#';
                          if ($child->route && Route::has($child->route)) {
                              try {
                                  $link = route($child->route);
                              } catch (\Exception $e) {
                                  // Route butuh parameter, biarkan tetap '#'
                              }
                          }
                      @endphp
                      <li>
                        <a href="{{ $link }}" class="{{ request()->routeIs($child->route) ? 'active' : '' }}">
                          <i class="{{ $child->icon ?? 'bi bi-dot' }} me-2"></i> {{ $child->title }}
                        </a>
                      </li>
                    @endif
                  @endforeach
                </ul>
              @else
                {{-- Menu tanpa Submenu --}}
                @php
                    $link = '#';
                    if ($menu->route && Route::has($menu->route)) {
                        try {
                            $link = route($menu->route);
                        } catch (\Exception $e) {}
                    }
                @endphp
                <a href="{{ $link }}" class="{{ request()->routeIs($menu->route) ? 'active' : '' }}">
                  <i class="{{ $menu->icon ?? 'bi bi-circle' }} me-2"></i> {{ $menu->title }}
                </a>
              @endif
            </li>
          @endif

        @endforeach
      </ul>
      {{-- <ul class="nav flex-column">
        @foreach ($menus as $menu)
        <li>
            @if ($menu->children->count() > 0)
              <div class="fw-bold"><i class="{{ $menu->icon }}"></i> {{ $menu->name }}</div>
              <ul class="nav flex-column ms-3 mt-1">
                  @foreach ($menu->children as $child)
                  <li><a href="{{ $child->route ? route($child->route) : '#' }}" class="{{ request()->routeIs($child->route) ? 'active' : '' }}"><i class="{{ $child->icon }} me-2"></i> {{ $child->title }}</a></li>
                  @endforeach
              </ul>
            @else
            <a href="{{ $menu->route ? route($menu->route) : '#' }}" class="{{ request()->routeIs($menu->route) ? 'active' : '' }}">
                <i class="{{ $menu->icon }} me-2"></i> {{ $menu->title }}
            </a>
            @endif
        </li>
        @endforeach
      </ul> --}}

      <hr class="text-secondary">
      <a href="{{ url('/logout') }}" class="text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1">
      {{-- Navbar --}}
      <nav class="navbar navbar-light bg-white border-bottom">
        <div class="container-fluid">
          <span class="navbar-text">
            👋 Hai, {{ Auth::user()->name ?? 'User' }}
          </span>
        </div>
      </nav>

      {{-- Content --}}
      <main class="p-4">
        @yield('content')
      </main>
    </div>
  </div>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
