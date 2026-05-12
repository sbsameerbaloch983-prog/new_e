@extends('layouts.frontend')

@section('title', 'STARLUXE | The Art of Luxury Shopping')

@section('content')

<!-- Hero Section -->
<section class="hero-section min-vh-100 d-flex align-items-center position-relative overflow-hidden">
    <!-- Animated background -->
    <div class="position-absolute top-0 start-0 w-100 h-100 z-0">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-20" style="background: radial-gradient(circle at 70% 30%, var(--primary-color), transparent 60%);"></div>
        <div class="position-absolute top-50 start-0 w-100 h-50 opacity-10" style="background: radial-gradient(circle at 20% 70%, var(--secondary-color), transparent 50%);"></div>
    </div>

    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="fade-in" style="animation-delay: 0.1s">
                    <span class="badge-ai mb-4 position-static d-inline-block px-3 py-2">Future Collection 2026</span>
                    <h1 class="display-1 fw-bold mb-4" style="line-height: 0.9;">
                        The Future of <br>
                        <span class="text-ai">Elegance.</span>
                    </h1>
                    <p class="lead text-muted mb-5 pe-lg-5">Experience the intersection of artificial intelligence and world-class luxury. Our curated selection redefines the boundaries of style and technology.</p>
                    <div class="d-flex flex-wrap gap-4">
                        <a href="{{ route('shop') }}" class="btn btn-premium">Explore Catalog <i class="bi bi-arrow-right ms-2"></i></a>
                        <a href="#" class="btn btn-outline-premium">View Lookbook</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-img-container position-relative fade-in" style="animation-delay: 0.3s">
                    <div class="glass-card p-3 animate-float">
                        <img src="{{ asset('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1200&q=80') }}" alt="AI Abstract" class="img-fluid rounded-4 shadow-2xl">
                    </div>
                    <!-- Floating cards -->
                    <div class="position-absolute bottom-0 start-0 translate-middle-x glass-card p-4 d-none d-md-block shadow-2xl" style="width: 240px; transform: translateY(40px);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-ai p-2 rounded-xl" style="background: var(--ai-gradient)"><i class="bi bi-cpu text-white"></i></div>
                            <div>
                                <p class="mb-0 fw-bold text-white">AI Curated</p>
                                <p class="mb-0 text-muted small">Personalized for you</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 border-top border-bottom border-secondary border-opacity-10">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <h2 class="text-ai mb-1">50k+</h2>
                <p class="text-muted text-uppercase small ls-2">Global Users</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-ai mb-1">120+</h2>
                <p class="text-muted text-uppercase small ls-2">AI Collections</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-ai mb-1">25</h2>
                <p class="text-muted text-uppercase small ls-2">Tech Hubs</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-ai mb-1">24/7</h2>
                <p class="text-muted text-uppercase small ls-2">AI Concierge</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 mt-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h6 class="text-ai text-uppercase ls-3 mb-2">Smart Categories</h6>
                <h2 class="display-5 text-white">Shop by <span class="text-ai">Innovation</span></h2>
            </div>
            <a href="{{ route('shop') }}" class="text-ai text-decoration-none fw-bold">Explore All <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('shop', ['category' => $category->slug]) }}" class="text-decoration-none">
                    <div class="glass-card text-center p-4 h-100 d-flex flex-column align-items-center justify-content-center border-hover group">
                        <div class="fs-1 text-ai mb-3 group-hover:scale-110 transition-transform"><i class="bi bi-lightning-charge"></i></div>
                        <h6 class="mb-0 text-white font-outfit">{{ $category->name }}</h6>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-ai text-uppercase ls-3 mb-2">Masterpieces</h6>
            <h2 class="display-5 text-white">Featured <span class="text-ai">Innovations</span></h2>
        </div>
        <div class="row g-4">
            @foreach($featured as $product)
            <div class="col-md-3">
                @include('frontend.partials.product_card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Banner Section -->
<section class="py-5">
    <div class="container">
        <div class="glass-card p-5 overflow-hidden position-relative" style="background: linear-gradient(90deg, #0f172a 0%, rgba(15,23,42,0.5) 100%);">
            <div class="row align-items-center">
                <div class="col-md-7 position-relative z-1">
                    <h2 class="display-4 mb-4 text-white">The AI <span class="text-ai">Era</span></h2>
                    <p class="lead text-muted mb-5">Join our neural network and gain early access to cyber-luxury releases and exclusive tech events.</p>
                    <a href="#" class="btn btn-premium">Connect Neural Link</a>
                </div>
                <div class="col-md-5">
                    <img src="{{ asset('https://images.unsplash.com/photo-1620641788421-7a1c342ea42e?auto=format&fit=crop&w=800&q=80') }}" alt="AI Vision" class="img-fluid rounded-4 shadow-2xl mt-4 mt-md-0">
                </div>
            </div>
            <div class="position-absolute top-0 end-0 w-50 h-100 opacity-20" style="background: radial-gradient(circle at center, var(--primary-color), transparent 70%);"></div>
        </div>
    </div>
</section>

<!-- Trending & New Arrivals -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 pe-lg-4 mb-5 mb-lg-0">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0 text-white">Trending <span class="text-ai">Now</span></h3>
                    <a href="#" class="text-ai text-decoration-none small fw-bold">View More</a>
                </div>
                <div class="row g-3">
                    @foreach($trending as $product)
                    <div class="col-6">
                        @include('frontend.partials.product_card', ['product' => $product])
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6 ps-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0 text-white">New <span class="text-ai">Systems</span></h3>
                    <a href="#" class="text-ai text-decoration-none small fw-bold">View More</a>
                </div>
                <div class="row g-3">
                    @foreach($newArrivals as $product)
                    <div class="col-6">
                        @include('frontend.partials.product_card', ['product' => $product])
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
