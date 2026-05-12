<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'STARLUXE | Premium Luxury E-Commerce')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    @yield('styles')
</head>
<body>

    <!-- Sticky Glass Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark glass-nav sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 d-flex align-items-center gap-2" href="{{ route('home') }}">
                <div class="logo-box">S</div>
                <div class="d-flex flex-column lh-1">
                    <span class="fs-4 tracking-tighter"><span class="text-ai">STAR</span><span class="text-white">LUXE</span></span>
                    <span class="text-[8px] text-muted tracking-[4px] font-light opacity-50" style="font-size: 8px; letter-spacing: 4px;">EST. 2026</span>
                </div>
            </a>
            
            <div class="d-flex align-items-center gap-3 d-lg-none">
                <a href="{{ route('cart.index') }}" class="text-light fs-5 position-relative">
                    <i class="bi bi-bag"></i>
                    <span class="cart-count-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-ai text-white" style="font-size: 10px; background: var(--ai-gradient)">{{ $cartCount ?? 0 }}</span>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link px-3 {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link px-3 dropdown-toggle" href="#" id="catDropdown" role="button" data-bs-toggle="dropdown">Collections</a>
                        <ul class="dropdown-menu dropdown-menu-dark border-0 shadow-2xl">
                            <li><a class="dropdown-item py-2" href="{{ route('shop') }}">All Collections</a></li>
                            <li><hr class="dropdown-divider border-secondary opacity-10"></li>
                            @php $navCategories = \App\Models\Category::all(); @endphp
                            @foreach($navCategories as $cat)
                                <li><a class="dropdown-item py-2" href="{{ route('category.products', $cat->slug) }}">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link px-3 {{ request()->routeIs('shop') && !request('category') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a></li>
                    <li class="nav-item"><a class="nav-link px-3 {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link px-3 {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                
                <div class="d-none d-lg-flex align-items-center gap-4">
                    <form action="{{ route('shop') }}" method="GET" class="position-relative">
                        <input type="text" name="search" class="form-control form-control-sm bg-dark border-secondary border-opacity-10 text-white rounded-pill px-3" placeholder="Search..." style="width: 150px;">
                        <button type="submit" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-muted p-2"><i class="bi bi-search"></i></button>
                    </form>

                    @php
                        $cartCount = 0;
                        if(Auth::check()) {
                            $cartCount = \App\Models\Cart::where('user_id', Auth::id())->count();
                        }
                    @endphp
                    
                    <a href="{{ route('cart.index') }}" class="text-light fs-5 position-relative hover-ai transition-all">
                        <i class="bi bi-bag"></i>
                        <span class="cart-count-badge position-absolute top-0 start-100 translate-middle badge rounded-pill text-white" style="font-size: 10px; background: var(--ai-gradient)">{{ $cartCount }}</span>
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-premium btn-sm dropdown-toggle rounded-pill" type="button" data-bs-toggle="dropdown">
                                {{ explode(' ', Auth::user()->name)[0] }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark border-0 shadow-2xl">
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                                <li><hr class="dropdown-divider border-secondary opacity-10"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-light text-decoration-none small fw-bold hover-ai">LOGIN</a>
                        <a href="{{ route('register') }}" class="btn btn-premium btn-sm">JOIN NOW</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Premium Footer -->
    <footer class="py-5 mt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4">
                    <a class="navbar-brand fw-bold fs-3 mb-4 d-flex align-items-center gap-2" href="{{ route('home') }}">
                        <div class="logo-box">S</div>
                        <span class="text-ai">STAR</span><span class="text-white">LUXE</span>
                    </a>
                    <p class="text-muted pe-lg-5 mb-4">Redefining luxury for the modern era. We source only the finest pieces from around the globe to bring you an unparalleled collection of prestige and elegance.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-ai fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-ai fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-ai fs-5"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="fw-bold mb-4 text-white">Quick Links</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}" class="text-muted text-decoration-none hover-ai">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="text-muted text-decoration-none hover-ai">Collections</a></li>
                        <li><a href="{{ route('about') }}" class="text-muted text-decoration-none hover-ai">Our Story</a></li>
                        <li><a href="{{ route('contact') }}" class="text-muted text-decoration-none hover-ai">Contact</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="fw-bold mb-4 text-white">Customer Care</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="#" class="text-muted text-decoration-none hover-ai">Shipping Policy</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover-ai">Returns & Exchanges</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover-ai">Size Guide</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover-ai">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-4 text-white">Join The Inner Circle</h5>
                    <p class="text-muted mb-4">Gain early access to limited edition releases and private events.</p>
                    <div class="input-group">
                        <input type="text" class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-start-pill px-4" placeholder="Email Address">
                        <button class="btn btn-premium rounded-end-pill" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <hr class="my-5 border-secondary opacity-10">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-muted small mb-0">&copy; 2026 STARLUXE. All Rights Reserved. Crafted with Passion.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" height="15" class="me-3 opacity-30">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="15" class="me-3 opacity-30">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" height="15" class="opacity-30">
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.min.js"></script>
    
    <script>
        const notyf = new Notyf({
            duration: 3000,
            position: { x: 'right', y: 'bottom' },
            types: [
                { type: 'success', background: '#6366f1', icon: false },
                { type: 'error', background: '#ec4899', icon: false }
            ]
        });

        $(document).ready(function() {
            $(document).on('click', '.add-to-cart-btn', function(e) {
                e.preventDefault();
                let productId = $(this).data('product-id');
                let quantity = $('#product-qty').val() || 1;

                $.ajax({
                    url: "{{ route('cart.add') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId,
                        quantity: quantity
                    },
                    success: function(response) {
                        if(response.status === 'success') {
                            $('.cart-count-badge').text(response.cart_count);
                            notyf.success(response.message);
                        } else {
                            notyf.error(response.message);
                            if(response.message === 'Please login first') {
                                setTimeout(() => window.location.href = "{{ route('login') }}", 1500);
                            }
                        }
                    }
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
