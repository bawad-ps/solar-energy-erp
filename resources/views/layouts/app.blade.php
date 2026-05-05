<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SolarERP - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Space+Mono&display=swap" rel="stylesheet">
    <style>
        :root {
            --sun: #F5A623; --bg: #F7F6F2; --surface: #FFFFFF;
            --text: #1A1916; --text2: #6B6960; --border: #E2DFD6;
            --green: #2D7D46; --red: #C0392B; --blue: #1565C0;
            --radius: 10px;
        }
        body { font-family: 'Cairo', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--surface); border-left: 1px solid var(--border); padding: 20px; }
        .main { flex: 1; padding: 30px; }
        .nav-item { display: block; padding: 12px; color: var(--text2); text-decoration: none; border-radius: 8px; margin-bottom: 5px; }
        .nav-item.active { background: var(--sun); color: white; }
        .card { background: var(--surface); border-radius: var(--radius); padding: 20px; border: 1px solid var(--border); margin-bottom: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--surface); padding: 20px; border-radius: var(--radius); border-bottom: 4px solid var(--sun); }
        .stat-value { font-size: 24px; font-weight: bold; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: right; padding: 12px; border-bottom: 2px solid var(--border); color: var(--text2); font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid var(--border); font-size: 14px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .status-paid, .status-completed { background: #EAF5EE; color: #2D7D46; }
        .status-overdue, .status-cancelled { background: #FDECEA; color: #C0392B; }
    </style>
</head>
<body>
<aside class="sidebar">
    <h2>SolarERP</h2>
    <nav>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">لوحة التحكم</a>
        <a href="{{ route('projects.index') }}" class="nav-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">المشاريع</a>
        <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">العملاء</a>
        <a href="{{ route('inventory.index') }}" class="nav-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}">المخزن</a>
        <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">الفواتير</a>
    </nav>
</aside>
<main class="main">
    <header style="margin-bottom: 30px;">
        <h1>@yield('title')</h1>
    </header>
    @yield('content')
</main>
</body>
</html>
