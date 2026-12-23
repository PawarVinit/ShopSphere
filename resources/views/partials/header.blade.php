<header>
    <h1>ShopSphere</h1>

    <nav>
        <a href="{{ route('home') }}">Home</a>

        @auth

            @if(auth()->user()->role === 'seller')
                <a href="{{ route('seller.dashboard') }}">Seller Dashboard</a>
                <a href="{{ route('seller.products.index') }}">My Products</a>
                <a href="{{ route('seller.orders.index') }}">My Orders</a>
            @endif

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                <a href="{{ route('admin.categories.index') }}">Categories</a>
                <a href="{{ route('admin.products.index') }}">Manage Products</a>
                <a href="{{ route('admin.sellers.index') }}">Manage Sellers</a>
                <a href="{{ route('admin.orders.index') }}">Manage Orders</a>
            @endif

            @if(auth()->user()->role === 'customer')
                <a href="{{ route('cart.index') }}">My Cart</a>
                <a href="{{ route('orders.index') }}">My Orders</a>
            @endif

        @else

            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>

        @endauth
    </nav>
</header>