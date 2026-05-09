<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kareha Autoworks DBMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800|manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-body">
    <div class="landing-shell">
        <section class="landing-hero">
            <div>
                <p class="eyebrow">Auto repair shop database management system</p>
                <h1>KAREHA AUTOWORKS AUTO REPAIR SHOP</h1>
                <p>
                    Manage customer profiles, vehicle registration, job orders, service tracking, inventory records, employee assignments, and payments in one internal system.
                </p>

                <div class="landing-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary">Open Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Log In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-secondary">Create Account</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="landing-card">
                <div class="landing-card__row">
                    <span>Core modules</span>
                    <strong>Customers, Vehicles, Employees</strong>
                </div>
                <div class="landing-card__row">
                    <span>Operations</span>
                    <strong>Job Orders, Services, Inventory</strong>
                </div>
                <div class="landing-card__row">
                    <span>Finance</span>
                    <strong>Payments and revenue tracking</strong>
                </div>
                <div class="landing-card__row">
                    <span>Scope</span>
                    <strong>Internal shop use only</strong>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
