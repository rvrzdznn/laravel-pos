<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel POS'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    @auth
        <nav style="padding: 15px; background: #f3f4f6;">
            <a href="{{ route('dashboard') }}">Dashboard</a> |
            <a href="{{ route('customers.index') }}">Customers</a> |
            <a href="{{ route('users.index') }}">Users</a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left: 20px;">
                @csrf
                <button type="submit">Log Out</button>
            </form>
        </nav>
    @endauth

    <main style="padding: 25px;">
        @yield('content')
    </main>

</body>
</html>
