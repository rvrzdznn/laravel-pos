
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Brew & Co. | POS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f7f7f5;
            color: #252820;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
        }

        .app-shell { display: flex; min-height: 100vh; }

        .sidebar {
            width: 245px;
            background: #202b27;
            color: #fff;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.7px;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .brand-sub {
            color: #aab7ae;
            font-size: 11px;
            letter-spacing: 2px;
            padding: 0 12px;
            margin-bottom: 42px;
            text-transform: uppercase;
        }

        .nav-label {
            color: #84958a;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin: 20px 0 10px;
        }

        .side-link {
            display: block;
            color: #d5ded8;
            text-decoration: none;
            padding: 12px;
            margin: 3px 0;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .side-link:hover, .side-link.active {
            background: #35473e;
            color: #fff;
        }

        .side-link.active { border-left: 3px solid #c6a879; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #3b4942;
            padding-top: 18px;
        }

        .main-area { flex: 1; min-width: 0; }

        .topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid #eaece8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 36px;
        }

        .topbar-title { font-weight: 700; font-size: 15px; }
        .topbar-user { font-size: 13px; color: #68736c; }

        .page-content {
            padding: 34px 36px;
            max-width: 1500px;
            margin: auto;
        }

        button, a { transition: .2s; }

        @media(max-width: 760px) {
            .app-shell { flex-direction: column; }
            .sidebar { width: 100%; padding: 18px; }
            .brand-sub { margin-bottom: 15px; }
            .nav-label { margin-top: 12px; }
            .sidebar-bottom { margin-top: 15px; }
            .topbar { padding: 0 18px; }
            .page-content { padding: 22px 16px; }
        }
    </style>
</head>

<body>
@auth
<div class="app-shell">

    <aside class="sidebar">
        <div class="brand">BREW & CO.</div>
        <div class="brand-sub">Point of Sale System</div>

        <div class="nav-label">MAIN MENU</div>

        <a href="{{ route('dashboard') }}"
           class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            ◫ &nbsp; Dashboard
        </a>

        <div class="nav-label">MANAGEMENT</div>

        <a href="{{ route('products.index') }}"
           class="side-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            ◧ &nbsp; Products
        </a>

        <a href="{{ route('customers.index') }}"
           class="side-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            ◉ &nbsp; Customers
        </a>

        <a href="{{ route('users.index') }}"
           class="side-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            ◈ &nbsp; Staff
        </a>

        <div class="nav-label">TRANSACTIONS</div>

        <a href="{{ route('sales.create') }}"
           class="side-link {{ request()->routeIs('sales.create') ? 'active' : '' }}">
            ＋ &nbsp; Record Sale
        </a>

        <a href="{{ route('sales.index') }}"
           class="side-link {{ request()->routeIs('sales.index') ? 'active' : '' }}">
            ▤ &nbsp; Sales History
        </a>

        <div class="sidebar-bottom">
            <div class="nav-label">ACCOUNT</div>
            <a href="{{ route('profile.edit') }}" class="side-link">
                ⚙ &nbsp; Profile Settings
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="side-link"
                    style="background:none;border:0;width:100%;text-align:left;cursor:pointer;">
                    ↪ &nbsp; Log Out
                </button>
            </form>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-title">Point of Sale Management</div>
            <div class="topbar-user">
                {{ auth()->user()->full_name ?? auth()->user()->username }}
            </div>
        </header>

        <main class="page-content">
            @yield('content')
        </main>
    </div>

</div>
@else
    <main class="page-content">
        @yield('content')
    </main>
@endauth

</body>
</html>
