<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MODA — Premium Fashion') </title>
    <meta name="description" content="@yield('meta_description', 'MODA — Shop premium fashion for Men, Women & Accessories.')">
    @yield('meta')
    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', 'MODA — Premium Fashion')">
    <meta property="og:description" content="@yield('meta_description', 'Shop premium fashion at MODA.')">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #000000;
            --bg: #ffffff;
            --section-bg: #f5f5f5;
            --accent: #c8102e;
            --gray: #888;
            --border: #e0e0e0;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; color: var(--primary); background: var(--bg); margin: 0; }
        h1,h2,h3,h4,h5,h6,.font-poppins { font-family: 'Poppins', sans-serif; }

        /* ─── Navbar ─── */
        .navbar { background: #fff; border-bottom: 1px solid var(--border); padding: 0 2rem; }
        .navbar-brand { font-family: 'Poppins', sans-serif; font-weight: 900; font-size: 1.8rem; letter-spacing: 0.08em; color: #000 !important; }
        .nav-link { font-family: 'Poppins', sans-serif; font-size: 0.82rem; font-weight: 500; letter-spacing: 0.05em; text-transform: uppercase; color: #000 !important; padding: 1.5rem 1rem !important; transition: opacity .2s; }
        .nav-link:hover { opacity: 0.5; }
        .nav-icon { font-size: 1.1rem; color: #000; text-decoration: none; position: relative; margin-left: 0.5rem; transition: opacity .2s; }
        .nav-icon:hover { opacity: 0.5; color: #000; }
        .cart-badge { position: absolute; top: -8px; right: -8px; background: #000; color: #fff; border-radius: 50%; font-size: 0.6rem; min-width: 16px; height: 16px; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; font-weight: 600; }

        /* ─── Buttons ─── */
        .btn-dark { background: #000; color: #fff; border: 2px solid #000; border-radius: 0; padding: 0.6rem 1.8rem; font-family: 'Poppins', sans-serif; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; transition: background .2s, color .2s; }
        .btn-dark:hover { background: #fff; color: #000; }
        .btn-outline-dark { background: #fff; color: #000; border: 2px solid #000; border-radius: 0; padding: 0.6rem 1.8rem; font-family: 'Poppins', sans-serif; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; transition: background .2s, color .2s; }
        .btn-outline-dark:hover { background: #000; color: #fff; }

        /* ─── Product Card ─── */
        .product-card { border: none; background: transparent; cursor: pointer; }
        .product-card .img-wrap { overflow: hidden; aspect-ratio: 3/4; background: var(--section-bg); }
        .product-card .img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .product-card:hover .img-wrap img { transform: scale(1.06); }
        .product-card .card-body { padding: 0.8rem 0 0; }
        .product-card .card-title { font-family: 'Poppins', sans-serif; font-size: 0.88rem; font-weight: 500; margin-bottom: 0.2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-card .price { font-size: 0.9rem; font-weight: 600; }
        .product-card .price-original { text-decoration: line-through; color: var(--gray); font-weight: 400; font-size: 0.82rem; }
        .badge-sale { background: var(--accent) !important; font-size: 0.65rem; font-family: 'Poppins', sans-serif; font-weight: 600; letter-spacing: 0.05em; }
        .badge-out { background: #888 !important; font-size: 0.65rem; font-family: 'Poppins', sans-serif; font-weight: 600; }

        /* ─── Sections ─── */
        .section-gray { background: var(--section-bg); }
        .section-title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.6rem; letter-spacing: 0.02em; margin-bottom: 0; }
        .section-subtitle { color: var(--gray); font-size: 0.88rem; }
        .divider { border-top: 2px solid #000; }

        /* ─── Hero ─── */
        .hero { background: #111; color: #fff; min-height: 500px; display: flex; align-items: center; position: relative; overflow: hidden; }
        .hero-bg { position: absolute; inset: 0; object-fit: cover; width: 100%; height: 100%; opacity: 0.35; }
        .hero-content { position: relative; }

        /* ─── Footer ─── */
        footer { background: #000; color: #fff; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.85rem; transition: color .2s; }
        footer a:hover { color: #fff; }
        footer .footer-brand { font-family: 'Poppins', sans-serif; font-weight: 900; font-size: 1.8rem; letter-spacing: 0.08em; }

        /* ─── Toast ─── */
        .toast-container { z-index: 1050; }
        .navbar { z-index: 1030; }

        /* ─── Size Selector ─── */
        .size-btn { border: 1.5px solid #000; background: #fff; color: #000; width: 42px; height: 42px; font-family: 'Poppins', sans-serif; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: background .2s, color .2s; }
        .size-btn.active, .size-btn:hover { background: #000; color: #fff; }

        /* ─── Search ─── */
        .search-dropdown { position: relative; }
        .search-results-dropdown { position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid #000; z-index: 1000; max-height: 300px; overflow-y: auto; display: none; }
        .search-results-dropdown.show { display: block; }
        .search-result-item { padding: 0.6rem 1rem; border-bottom: 1px solid var(--border); cursor: pointer; text-decoration: none; color: #000; display: block; }
        .search-result-item:hover { background: var(--section-bg); }

        /* ─── Misc ─── */
        .empty-state { text-align: center; padding: 5rem 1rem; }
        .empty-state i { font-size: 4rem; color: var(--border); }
        .status-badge { font-family: 'Poppins', sans-serif; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; padding: 0.3rem 0.7rem; border-radius: 2px; }
        input[type=number]::-webkit-inner-spin-button { opacity: 1; }

        /* ─── Category Boxes ─── */
        .cat-box { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 140px; border: 2px solid #000; background: #fff; color: #000; transition: background 0.25s ease, color 0.25s ease; }
        .cat-box:hover { background: #000; color: #fff; }
        .cat-box-icon { font-size: 2rem; margin-bottom: 0.6rem; color: inherit; transition: color 0.25s ease; }
        .cat-box-label { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 0.82rem; letter-spacing: 0.14em; text-transform: uppercase; color: inherit; transition: color 0.25s ease; }

        /* ─── Pagination ─── */
        nav[role="navigation"] { display: flex; justify-content: center; }
        nav[role="navigation"] svg { width: 16px; height: 16px; display: inline-block; vertical-align: middle; }
        nav[role="navigation"] span, nav[role="navigation"] a { display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; margin: 0 2px; font-family: 'Poppins', sans-serif; font-size: 0.8rem; font-weight: 500; border: 1.5px solid #e0e0e0; text-decoration: none; color: #000; transition: background .2s, color .2s, border-color .2s; }
        nav[role="navigation"] a:hover { background: #000; color: #fff; border-color: #000; }
        nav[role="navigation"] span[aria-current="page"] > span { background: #000; color: #fff; border-color: #000; min-width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; padding: 0 10px; }
        nav[role="navigation"] span[aria-disabled="true"] span { color: #ccc; border-color: #eee; cursor: default; }
        .pagination { display: flex; flex-wrap: wrap; gap: 4px; list-style: none; padding: 0; margin: 1.5rem 0 0; justify-content: center; }
        .pagination .page-item .page-link { border-radius: 0; font-family: 'Poppins', sans-serif; font-size: 0.8rem; color: #000; border: 1.5px solid #e0e0e0; padding: 0.4rem 0.75rem; }
        .pagination .page-item.active .page-link { background: #000; border-color: #000; color: #fff; }
        .pagination .page-item .page-link:hover { background: #000; color: #fff; border-color: #000; }
        .pagination svg { width: 14px !important; height: 14px !important; max-width: 14px; max-height: 14px; }

        @media (max-width: 768px) {
            .hero { min-height: 350px; }
            .section-title { font-size: 1.3rem; }
            .navbar-brand { font-size: 1.4rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Toast Notifications --}}
@if(session('success') || session('error'))
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1050">
    <div class="toast show align-items-center text-white border-0 {{ session('success') ? 'bg-dark' : 'bg-danger' }}" role="alert" aria-live="assertive">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi {{ session('success') ? 'bi-check-circle' : 'bi-exclamation-circle' }} me-2"></i>
                {{ session('success') ?? session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">MODA</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.category', 'men') }}">Men</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.category', 'women') }}">Women</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.category', 'accessories') }}">Accessories</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}">Shop All</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('blog.index') }}">Blog</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                {{-- Search --}}
                <div class="search-dropdown d-none d-lg-block" style="width:200px">
                    <input type="text" id="navSearch" class="form-control form-control-sm border-dark rounded-0" placeholder="Search...">
                    <div class="search-results-dropdown" id="searchDropdown"></div>
                </div>

                {{-- Cart --}}
                @auth
                <a href="{{ route('cart.index') }}" class="nav-icon">
                    <i class="bi bi-bag"></i>
                    @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity'); @endphp
                    @if($cartCount > 0)
                    <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>

                {{-- Wishlist badge --}}
                <a href="{{ route('wishlist.index') }}" class="nav-icon">
                    <i class="bi bi-heart"></i>
                    @php $wishCount = \App\Models\Wishlist::where('user_id', auth()->id())->count(); @endphp
                    @if($wishCount > 0)
                    <span class="cart-badge">{{ $wishCount }}</span>
                    @endif
                </a>

                {{-- Account Dropdown --}}
                <div class="dropdown">
                    <a class="nav-icon" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                        <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->name }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-grid me-2"></i>My Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-bag-check me-2"></i>My Orders</a></li>
                        <li><a class="dropdown-item" href="{{ route('track.index') }}"><i class="bi bi-geo-alt me-2"></i>Track Order</a></li>
                        @if(auth()->user()->role === 'admin')
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <a href="{{ route('login') }}" class="nav-icon"><i class="bi bi-person"></i></a>
                <a href="{{ route('cart.index') }}" class="nav-icon"><i class="bi bi-bag"></i></a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="footer-brand mb-2">MODA</div>
                <p style="color:rgba(255,255,255,0.6);font-size:0.88rem;max-width:280px">Premium fashion for the modern aesthetic. Minimal, timeless, yours.</p>
            </div>
            <div class="col-md-2">
                <h6 class="text-white mb-3" style="font-family:'Poppins',sans-serif;font-weight:600;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase">Shop</h6>
                <ul class="list-unstyled">
                    <li class="mb-1"><a href="{{ route('shop.category', 'men') }}">Men</a></li>
                    <li class="mb-1"><a href="{{ route('shop.category', 'women') }}">Women</a></li>
                    <li class="mb-1"><a href="{{ route('shop.category', 'accessories') }}">Accessories</a></li>
                    <li class="mb-1"><a href="{{ route('shop') }}">Shop All</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="text-white mb-3" style="font-family:'Poppins',sans-serif;font-weight:600;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase">Help</h6>
                <ul class="list-unstyled">
                    @auth
                    <li class="mb-1"><a href="{{ route('orders.index') }}">Orders</a></li>
                    <li class="mb-1"><a href="{{ route('profile.index') }}">Account</a></li>
                    @else
                    <li class="mb-1"><a href="{{ route('login') }}">Login</a></li>
                    <li class="mb-1"><a href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex gap-3 justify-content-end mb-3">
                    <a href="#" style="color:rgba(255,255,255,0.7);font-size:1.3rem;"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="color:rgba(255,255,255,0.7);font-size:1.3rem;"><i class="bi bi-facebook"></i></a>
                    <a href="#" style="color:rgba(255,255,255,0.7);font-size:1.3rem;"><i class="bi bi-tiktok"></i></a>
                </div>
                <p style="color:rgba(255,255,255,0.4);font-size:0.78rem">Pay securely with eSewa or Cash on Delivery.</p>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,0.1);margin-top:2rem">
        <p class="mb-0 text-center" style="color:rgba(255,255,255,0.35);font-size:0.78rem">&copy; {{ date('Y') }} MODA Shop. All rights reserved.</p>
    </div>
</footer>

{{-- AI shopping assistant (resources/views/components/chatbot.blade.php) --}}
<x-chatbot />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Tawk.to Live Chat -->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/default/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<script>
// Toast auto-hide
document.querySelectorAll('.toast').forEach(el => {
    setTimeout(() => el.classList.remove('show'), 4000);
});

// Live search suggestions
const navSearch = document.getElementById('navSearch');
const searchDropdown = document.getElementById('searchDropdown');
if (navSearch) {
    let searchTimer;
    navSearch.addEventListener('input', function() {
        clearTimeout(searchTimer);
        const q = this.value.trim();
        if (q.length < 2) { searchDropdown.classList.remove('show'); return; }
        searchTimer = setTimeout(() => {
            fetch(`/search/suggestions?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (data.length === 0) { searchDropdown.classList.remove('show'); return; }
                    searchDropdown.innerHTML = data.map(p =>
                        `<a href="/product/${p.slug}" class="search-result-item">
                            <div class="fw-medium" style="font-size:0.85rem">${p.name}</div>
                            <div class="text-muted" style="font-size:0.75rem">NPR ${Number(p.price).toLocaleString()}</div>
                        </a>`
                    ).join('');
                    searchDropdown.classList.add('show');
                });
        }, 300);
    });
    document.addEventListener('click', e => {
        if (!e.target.closest('.search-dropdown')) searchDropdown.classList.remove('show');
    });
    navSearch.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            window.location.href = `/search?q=${encodeURIComponent(navSearch.value)}`;
        }
    });
}
</script>
@stack('scripts')
</body>
</html>
