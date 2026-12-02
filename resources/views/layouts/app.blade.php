
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Мой баланс')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #268565;
            --primary-light: #e9f5ef;
            --body-bg: #f5f7f6;
            --sidebar-width: 250px;
            --text: #26332e;
            --muted: #84918b;
        }

        body {
            background: var(--body-bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #edf0ee;
            padding: 25px 18px;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 45px;
            padding-left: 8px;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: var(--primary);
            color: white;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .menu-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 10px;
            margin-bottom: 12px;
        }

        .nav-link {
            color: #69766f;
            padding: 12px 13px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .nav-link i {
            font-size: 18px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid #edf0ee;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .page-content {
            padding: 35px;
            max-width: 1500px;
            margin: 0 auto;
        }

        .card-custom {
            background: #fff;
            border: 1px solid #edf0ee;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 700;
            margin-top: 12px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 20px;
        }

        .btn-primary-custom {
            background: var(--primary);
            border: none;
            color: white;
            border-radius: 9px;
            padding: 10px 17px;
        }

        .btn-primary-custom:hover {
            background: #1e7053;
            color: white;
        }

        .table > :not(caption) > * > * {
            padding: 14px 12px;
        }

        .mobile-menu {
            display: none;
        }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .25s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu {
                display: inline-block;
            }

            .page-content {
                padding: 20px 15px;
            }

            .topbar {
                padding: 0 15px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar" id="sidebar">

        <div class="logo">
            <div class="logo-icon">
                <i class="bi bi-activity"></i>
            </div>
            Мой баланс
        </div>

        <div class="menu-label">Основное</div>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                Главная
            </a>

            <a href="{{ route('events.create') }}"
                class="nav-link {{ request()->routeIs('events.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i>
                    Добавить событие
                </a>

            <a href="{{ route('events.index') }}"
            class="nav-link {{ request()->routeIs('events.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                История
            </a>

            <div class="menu-label mt-4">Мои данные</div>

            <a href="{{ route('actions.index') }}"
                class="nav-link {{ request()->routeIs('actions.*') ? 'active' : '' }}">
                    <i class="bi bi-layers"></i>
                    Мои действия
            </a>

            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-folder2"></i>
                    Категории
            </a>

            <a href="{{ route('analytics.index') }}" 
                class="nav-link  {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i>
                Аналитика
            </a>
        </nav>

        <div class="position-absolute bottom-0 start-0 w-100 p-3">
            <div class="border-top pt-3 px-2 text-muted small">
                Личный дневник самонаблюдения
            </div>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light mobile-menu"
                        onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <span class="fw-semibold">@yield('header', 'Главная')</span>
            </div>

            <div class="text-muted">
                <i class="bi bi-calendar3 me-2"></i>
                {{ now()->translatedFormat('d F Y') }}
            </div>

        </header>

        <div class="page-content">
            @yield('content')
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>
