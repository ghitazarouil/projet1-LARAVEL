<!DOCTYPE html>
<html>

<head>
    <title>Mon site | @yield('title')</title>
    <style>
        .alert { padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-warning { background-color: #fff3cd; color: #856404; }
        .alert-danger  { background-color: #f8d7da; color: #721c24; }
        .alert-info    { background-color: #d1ecf1; color: #0c5460; }
    </style>
</head>

<body>
    {{--<header>
        <h1>Header du site</h1>
    </header>
    <main>
        @yield('content')
    </main>
    <footer>
        <p>Footer du site</p>
    </footer>  --}}
    <x-nav-bar />

    <main>
        @yield('content')
    </main>

    <x-footer />
</body>

</html>