<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard')</title>

  {{-- Bootstrap 5 --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  {{-- Bootstrap Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --sidebar-bg: #212529;
      --sidebar-color: #adb5bd;
      --sidebar-hover: #495057;
    }

    [data-theme="dark"] {
      --sidebar-bg: #1e1e1e;
      --sidebar-color: #ccc;
      --sidebar-hover: #333;
      --bs-body-bg: #121212;
      --bs-body-color: #f8f9fa;
    }

    body {
      background-color: var(--bs-body-bg);
      color: var(--bs-body-color);
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .sidebar {
      width: 250px;
      min-height: 100vh;
      background-color: var(--sidebar-bg);
      color: var(--sidebar-color);
      transition: all 0.3s ease;
    }

    .sidebar a {
      color: var(--sidebar-color);
      text-decoration: none;
      display: block;
      padding: 10px 15px;
      border-radius: 4px;
    }

    .sidebar a.active,
    .sidebar a:hover {
      background-color: var(--sidebar-hover);
      color: #fff;
    }

    .sidebar.collapsed {
      width: 70px;
    }

    .sidebar.collapsed .nav-text {
      display: none;
    }

    .notif-badge {
      background: red;
      color: white;
      font-size: 0.75rem;
      border-radius: 50%;
      padding: 3px 6px;
      position: absolute;
      top: 2px;
      right: 5px;
    }

    .breadcrumb {
      background: transparent;
      margin-bottom: 0;
    }

    @media (max-width: 992px) {
      .sidebar {
        position: fixed;
        left: -250px;
        top: 0;
        z-index: 1050;
      }
      .sidebar.active {
        left: 0;
      }
    }
  </style>
</head>

<body>
  <div class="d-flex" id="wrapper">
    {{-- Sidebar --}}
    <div class="sidebar p-3" id="sidebar">
      <h4 class="text-white mb-4 d-flex justify-content-between align-items-center">
        <span class="nav-text">Admin Panel</span>
        <button class="btn btn-sm btn-light d-lg-none" id="closeSidebar"><i class="bi bi-x"></i></button>
      </h4>

      <ul class="nav flex-column">
        @foreach ($menus as $menu)
          @if ($menu->is_active)
            <li class="mb-2">
              @if ($menu->children->count() > 0)
                <div class="fw-bold text-white dropdown-toggle" data-bs-toggle="collapse" href="#menu-{{ $menu->id }}" role="button">
                  <i class="{{ $menu->icon ?? 'bi bi-folder' }}"></i>
                  <span class="nav-text">{{ $menu->title }}</span>
                </div>
                <ul class="nav flex-column collapse ms-3" id="menu-{{ $menu->id }}">
                  @foreach ($menu->children as $child)
                    @if ($child->is_active)
                      @php
                          $link = '#';
                          if ($child->route && Route::has($child->route)) {
                              try { $link = route($child->route); } catch (\Exception $e) {}
                          }
                      @endphp
                      <li>
                        <a href="{{ $link }}" class="{{ request()->routeIs($child->route) ? 'active' : '' }}">
                          <i class="{{ $child->icon ?? 'bi bi-dot' }} me-2"></i> <span class="nav-text">{{ $child->title }}</span>
                        </a>
                      </li>
                    @endif
                  @endforeach
                </ul>
              @else
                @php
                    $link = '#';
                    if ($menu->route && Route::has($menu->route)) {
                        try { $link = route($menu->route); } catch (\Exception $e) {}
                    }
                @endphp
                <a href="{{ $link }}" class="{{ request()->routeIs($menu->route) ? 'active' : '' }}">
                  <i class="{{ $menu->icon ?? 'bi bi-circle' }} me-2"></i> <span class="nav-text">{{ $menu->title }}</span>
                </a>
              @endif
            </li>
          @endif
        @endforeach
      </ul>

      <hr class="text-secondary">
      <a href="{{ url('/logout') }}" class="text-danger">
        <i class="bi bi-box-arrow-left me-2"></i> <span class="nav-text">Logout</span>
      </a>
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1">
      {{-- Navbar --}}
      <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top px-3">
        <button class="btn btn-outline-secondary me-2" id="toggleSidebar"><i class="bi bi-list"></i></button>
        <div class="d-flex align-items-center flex-grow-1 justify-content-between">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
          </ol>

          <div class="d-flex align-items-center">
            {{-- Notifikasi --}}
            <div class="position-relative me-3">
              <i class="bi bi-bell fs-5"></i>
              <span class="notif-badge">3</span>
            </div>

            {{-- Dark mode toggle --}}
            <button class="btn btn-sm btn-outline-secondary" id="toggleTheme">
              <i class="bi bi-sun" id="themeIcon"></i>
            </button>

            <span class="ms-3">👋 {{ Auth::user()->name ?? 'User' }}</span>
          </div>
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

  <script>
    // Sidebar toggle
    const sidebar = document.getElementById('sidebar');
    document.getElementById('toggleSidebar').addEventListener('click', () => {
      if (window.innerWidth < 992) {
        sidebar.classList.toggle('active');
      } else {
        sidebar.classList.toggle('collapsed');
      }
    });

    document.getElementById('closeSidebar').addEventListener('click', () => sidebar.classList.remove('active'));

    // Dark mode toggle
    const themeToggle = document.getElementById('toggleTheme');
    const themeIcon = document.getElementById('themeIcon');
    const html = document.documentElement;

    const savedTheme = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-theme', savedTheme);
    themeIcon.className = savedTheme === 'dark' ? 'bi bi-moon' : 'bi bi-sun';

    themeToggle.addEventListener('click', () => {
      const newTheme = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      html.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      themeIcon.className = newTheme === 'dark' ? 'bi bi-moon' : 'bi bi-sun';
    });
  </script>
</body>
</html>
