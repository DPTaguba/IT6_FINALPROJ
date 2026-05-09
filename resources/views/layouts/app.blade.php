<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trim($__env->yieldContent('title', $title ?? 'Kareha Autoworks DBMS')) }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800|manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body">
    <div class="app-backdrop"></div>

    <div class="app-shell">
        <aside class="app-sidebar">
            <a href="{{ route('dashboard') }}" class="brand-mark">
                <span class="brand-mark__badge">KA</span>
                <span>
                    <strong>Kareha Autoworks</strong>
                    <small>Repair Shop DBMS</small>
                </span>
            </a>

            <nav class="nav-stack">
                <a href="{{ route('dashboard') }}" class="nav-pill {{ request()->routeIs('dashboard') ? 'nav-pill--active' : '' }}">Dashboard</a>
                <a href="{{ route('customers.index') }}" class="nav-pill {{ request()->routeIs('customers.*') ? 'nav-pill--active' : '' }}">Customers</a>
                <a href="{{ route('vehicles.index') }}" class="nav-pill {{ request()->routeIs('vehicles.*') ? 'nav-pill--active' : '' }}">Vehicles</a>
                <a href="{{ route('employees.index') }}" class="nav-pill {{ request()->routeIs('employees.*') ? 'nav-pill--active' : '' }}">Employees</a>
                <a href="{{ route('services.index') }}" class="nav-pill {{ request()->routeIs('services.*') ? 'nav-pill--active' : '' }}">Services</a>
                <a href="{{ route('inventory.index') }}" class="nav-pill {{ request()->routeIs('inventory.*') ? 'nav-pill--active' : '' }}">Inventory</a>
                <a href="{{ route('job-orders.index') }}" class="nav-pill {{ request()->routeIs('job-orders.*') ? 'nav-pill--active' : '' }}">Job Orders</a>
                <a href="{{ route('payments.index') }}" class="nav-pill {{ request()->routeIs('payments.*') ? 'nav-pill--active' : '' }}">Payments</a>
            </nav>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Internal operations only</p>
                    <h1 class="topbar__title">
                        @hasSection('title')
                            @yield('title')
                        @elseif (isset($header))
                            {!! strip_tags((string) $header) !!}
                        @else
                            Kareha Autoworks DBMS
                        @endif
                    </h1>
                </div>

                <div class="topbar__actions">
                    <a href="{{ route('profile.edit') }}" class="btn-secondary">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-dark">Log out</button>
                    </form>
                </div>
            </header>

            <main class="content-area">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following:</strong>
                        <ul class="mt-2 space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (isset($slot))
                    {{ $slot }}
                @else
                    @yield('content')
                @endif
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
