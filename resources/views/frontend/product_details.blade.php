@extends('layouts.frontend')

@section('title', $product->name . ' | STARLUXE')

@section('content')

<section class="py-5 mt-5">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Product Gallery -->
            <div class="col-lg-6">
                <div class="glass-card p-3 sticky-top border-secondary border-opacity-10 shadow-2xl" style="top: 100px;">
                    <div class="product-img-wrapper mb-3" style="aspect-ratio: auto; height: 600px;">
                        <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" class="img-fluid rounded-4 w-100 h-100 object-fit-cover shadow-2xl animate-float" id="main-product-img">
                    </div>
                    <div class="row g-2">
                        @php $images = json_decode($product->images) ?? [$product->thumbnail]; @endphp
                        @foreach($images as $img)
                        <div class="col-3">
                            <div class="glass-card p-1 cursor-pointer hover-ai transition-all border-secondary border-opacity-10">
                                <img src="{{ asset($img) }}" class="img-fluid rounded-3 thumbnail-selector" onclick="document.getElementById('main-product-img').src = this.src">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="fade-in">
                    <h6 class="text-ai text-uppercase ls-3 mb-2 font-inter">{{ $product->category->name ?? 'System Unit' }}</h6>
                    <h1 class="display-4 fw-bold mb-3 text-white font-outfit">{{ $product->name }}</h1>
                    
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="text-ai fs-5">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span class="ms-2 text-white fw-bold">{{ $product->rating }}</span>
                        </div>
                        <span class="text-muted">|</span>
                        <span class="text-muted small">512 Neural Ratings</span>
                    </div>

                    <h2 class="text-white display-5 mb-4 font-outfit">${{ number_format($product->price, 0) }}</h2>
                    
                    <p class="text-muted lead mb-5 font-inter">
                        {{ $product->short_desc }}
                    </p>

                    <div class="glass-card p-4 mb-5 border-secondary border-opacity-10 shadow-2xl">
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="text-muted small text-uppercase fw-bold mb-2 d-block font-inter">Quantity</label>
                                <div class="input-group" style="width: 140px;">
                                    <button class="btn btn-outline-secondary border-opacity-20 text-white" onclick="changeQty(-1)">-</button>
                                    <input type="number" id="product-qty" class="form-control bg-transparent border-secondary border-opacity-20 text-white text-center" value="1" min="1">
                                    <button class="btn btn-outline-secondary border-opacity-20 text-white" onclick="changeQty(1)">+</button>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <button class="btn btn-premium w-100 py-3 add-to-cart-btn shadow-lg">
                                    <i class="bi bi-cpu me-2"></i> Acquire System
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="accordion accordion-flush bg-transparent" id="productAccordion">
                        <div class="accordion-item bg-transparent border-secondary border-opacity-10">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white fw-bold font-outfit" type="button" data-bs-toggle="collapse" data-bs-target="#desc">
                                    Technical Specifications
                                </button>
                            </h2>
                            <div id="desc" class="accordion-collapse collapse show" data-bs-parent="#productAccordion">
                                <div class="accordion-body text-muted font-inter">
                                    {{ $product->long_desc }}
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent border-secondary border-opacity-10">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white fw-bold font-outfit" type="button" data-bs-toggle="collapse" data-bs-target="#shipping">
                                    Neural Logistics
                                </button>
                            </h2>
                            <div id="shipping" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                                <div class="accordion-body text-muted font-inter">
                                    Complimentary quantum-encrypted delivery on all systems. Neural recalibration accepted within 30 cycles.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="mt-5 pt-5">
            <h2 class="display-6 fw-bold mb-5 text-white font-outfit">Compatible <span class="text-ai">Systems</span></h2>
            <div class="row g-4">
                @php 
                    $related = \App\Models\Product::where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get();
                @endphp
                @foreach($related as $rel)
                <div class="col-md-3">
                    @include('frontend.partials.product_card', ['product' => $rel])
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function changeQty(amt) {
    let input = document.getElementById('product-qty');
    let val = parseInt(input.value) + amt;
    if (val < 1) val = 1;
    input.value = val;
}
</script>
@endsection
