<div class="glass-card product-card p-3 h-100 d-flex flex-column border-secondary border-opacity-10">
    <div class="product-img-wrapper mb-3">
        <a href="{{ route('product.details', $product->slug) }}">
            <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" class="img-fluid rounded-4">
        </a>
        @if($product->is_new)
            <span class="badge-ai">New</span>
        @elseif($product->is_trending)
            <span class="badge-ai" style="background: var(--cyan-gradient)">Trending</span>
        @endif
        <div class="position-absolute top-0 end-0 p-3 opacity-0 group-hover:opacity-100 transition-all">
            <button class="btn btn-dark btn-sm rounded-xl shadow-lg border border-secondary border-opacity-20"><i class="bi bi-heart"></i></button>
        </div>
    </div>
    
    <div class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <h6 class="text-muted small text-uppercase ls-1 mb-0 font-inter">{{ $product->brand->name ?? 'NextGen Brand' }}</h6>
            <div class="text-ai small"><i class="bi bi-star-fill"></i> {{ $product->rating }}</div>
        </div>
        <h5 class="fw-bold mb-3 font-outfit">
            <a href="{{ route('product.details', $product->slug) }}" class="text-white text-decoration-none hover-ai transition-all">
                {{ $product->name }}
            </a>
        </h5>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-secondary border-opacity-10">
        <span class="fw-bold text-white fs-5 font-outfit">${{ number_format($product->price, 0) }}</span>
        <button class="btn btn-premium btn-sm px-3 add-to-cart-btn" data-product-id="{{ $product->id }}">
            <i class="bi bi-bag-plus"></i>
        </button>
    </div>
</div>

<style>
.group-hover\:opacity-100 { transition: var(--transition); }
.glass-card:hover .group-hover\:opacity-100 { opacity: 1 !important; }
.hover-ai:hover { background: var(--ai-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.ls-1 { letter-spacing: 1px; }
</style>
