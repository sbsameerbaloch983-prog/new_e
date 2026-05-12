@extends('layouts.frontend')

@section('title', 'Our Story | STARLUXE Heritage')

@section('content')

<!-- About Hero -->
<section class="py-5 bg-black mt-5 overflow-hidden position-relative">
    <div class="container py-5 text-center position-relative z-1">
        <h6 class="text-gold text-uppercase ls-3 mb-3">Since 1924</h6>
        <h1 class="display-1 fw-bold mb-4">A Century of <br> <span class="text-gold">Excellence</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 800px;">Crafting moments of luxury and prestige for the world's most discerning individuals. Our heritage is built on a foundation of uncompromising quality and timeless design.</p>
    </div>
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background: radial-gradient(circle at center, var(--secondary-color), transparent 70%);"></div>
</section>

<!-- Vision Section -->
<section class="py-5 mt-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="glass-card p-2">
                    <img src="https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?auto=format&fit=crop&w=1200&q=80" alt="Vision" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="display-4 fw-bold mb-4">The <span class="text-gold">Vision</span></h2>
                <p class="text-muted mb-4">At STARLUXE, we believe that luxury is not just about a price tag, but about the story, the craftsmanship, and the emotion behind every piece. We travel the world to find artisans who share our passion for perfection.</p>
                <div class="row g-4 mt-2">
                    <div class="col-sm-6">
                        <div class="glass-card p-4">
                            <h4 class="text-gold fw-bold mb-2">Authenticity</h4>
                            <p class="text-muted small mb-0">Every item is guaranteed 100% authentic with original certifications.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="glass-card p-4">
                            <h4 class="text-gold fw-bold mb-2">Exclusivity</h4>
                            <p class="text-muted small mb-0">Limited editions and private collections unavailable anywhere else.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
