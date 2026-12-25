<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'ShopSphere')</title>
</head>
<body>
    @include('partials.header')
    <main>
    {{-- Error Message --}}

    @yield('content')
    </main>
    <footer>
        <p>Copyright © ShopSphere 2026</p>
    </footer>
</body>
</html>