@extends('layouts.frontend')

@section('title', 'Shop | STARLUXE Premium Collections')

@section('content')

<!-- Page Header -->
<section class="py-5 border-bottom border-secondary border-opacity-10 mt-5">
    <div class="container py-4">
        <h1 class="display-4 fw-bold mb-0 text-white">The <span class="text-ai">Catalog</span></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mt-3 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-muted text-decoration-none hover-ai">Home</a></li>
                <li class="breadcrumb-item active text-ai" aria-current="page">Catalog</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-5 mb-lg-0">
                <div class="glass-card p-4 sticky-top border-secondary border-opacity-10 shadow-2xl" style="top: 100px;">
                    <form action="{{ route('shop') }}" method="GET" id="filter-form">
                        <div class="mb-4">
                            <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-10 pb-2 text-white">Search</h5>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search systems..." value="{{ request('search') }}">
                                <button class="btn btn-premium px-3" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-10 pb-2 text-white">Systems</h5>
                            <div class="d-flex flex-column gap-2">
                                <a href="{{ route('shop') }}" class="text-decoration-none {{ !request('category') ? 'text-ai fw-bold' : 'text-muted' }} hover-ai">All Systems</a>
                                @foreach($categories as $cat)
                                <a href="{{ route('shop', ['category' => $cat->slug] + request()->except('category')) }}" 
                                   class="text-decoration-none {{ request('category') == $cat->slug ? 'text-ai fw-bold' : 'text-muted' }} hover-ai">
                                    {{ $cat->name }}
                                </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-10 pb-2 text-white">Price Range</h5>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-outline-premium btn-sm w-100 mt-3">Apply Neural Filter</button>
                        </div>

                        <a href="{{ route('shop') }}" class="btn btn-link text-muted text-decoration-none w-100 text-center small hover-ai">Reset Filters</a>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="mb-0 text-muted">Showing <span class="text-white">{{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }}</span> of {{ $products->total() }} units</p>
                    <div class="d-flex align-items-center gap-3">
                        <select class="form-select" style="width: 200px;">
                            <option>Relevance</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest Systems</option>
                        </select>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse($products as $product)
                    <div class="col-md-6 col-xl-4">
                        @include('frontend.partials.product_card', ['product' => $product])
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-cpu-fill display-1 text-muted opacity-20"></i>
                        <h3 class="mt-4 text-white">No systems found</h3>
                        <p class="text-muted">Try adjusting your neural filters or search terms.</p>
                        <a href="{{ route('shop') }}" class="btn btn-premium mt-3">Reset All Filters</a>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
