<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'ShopSphere')</title>
</head>
<body>

    @include('partials.header')

    <main>

    {{-- Success Message --}}
    @if(session('success'))
        <div style="color: green; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div style="color: red; margin: 10px 0;">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

    </main>

    <footer>
        <p>Copyright © ShopSphere 2026</p>
    </footer>

</body>
</html>