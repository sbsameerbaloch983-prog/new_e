@extends('layouts.frontend')

@section('title', 'Checkout | STARLUXE Secure Payment')

@section('content')

<section class="py-5 mt-5">
    <div class="container py-5">
        <h1 class="display-4 fw-bold mb-5">Secure <span class="text-gold">Checkout</span></h1>

        <div class="row g-5">
            <div class="col-lg-8">
                <div class="glass-card p-5 mb-4">
                    <h4 class="fw-bold mb-4 border-bottom border-dark pb-3">Shipping Details</h4>
                    <form id="checkout-form">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">First Name</label>
                                <input type="text" class="form-control bg-dark border-dark text-white p-3" value="{{ Auth::user()->name ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Last Name</label>
                                <input type="text" class="form-control bg-dark border-dark text-white p-3">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Email Address</label>
                                <input type="email" class="form-control bg-dark border-dark text-white p-3" value="{{ Auth::user()->email ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Street Address</label>
                                <input type="text" class="form-control bg-dark border-dark text-white p-3 mb-2" placeholder="House number and street name">
                                <input type="text" class="form-control bg-dark border-dark text-white p-3" placeholder="Apartment, suite, unit, etc. (optional)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">City</label>
                                <input type="text" class="form-control bg-dark border-dark text-white p-3">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Postal Code</label>
                                <input type="text" class="form-control bg-dark border-dark text-white p-3">
                            </div>
                        </div>
                    </form>
                </div>

                <div class="glass-card p-5">
                    <h4 class="fw-bold mb-4 border-bottom border-dark pb-3">Payment Method</h4>
                    <div class="d-flex flex-column gap-3">
                        <div class="form-check glass-card p-3 border-dark hover-border-gold transition-all">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment" id="stripe" checked>
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100 cursor-pointer" for="stripe">
                                <span>Credit / Debit Card</span>
                                <div>
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" height="15" class="me-2">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="15">
                                </div>
                            </label>
                        </div>
                        <div class="form-check glass-card p-3 border-dark hover-border-gold transition-all">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment" id="paypal">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100 cursor-pointer" for="paypal">
                                <span>PayPal Express</span>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" height="15">
                            </label>
                        </div>
                        <div class="form-check glass-card p-3 border-dark hover-border-gold transition-all">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment" id="bank">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100 cursor-pointer" for="bank">
                                <span>Bank Transfer</span>
                                <i class="bi bi-bank text-gold"></i>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card p-4 sticky-top" style="top: 100px;">
                    <h4 class="fw-bold mb-4">Your Order</h4>
                    @php
                        $cartItems = [];
                        if(Auth::check()) {
                            $cartItems = \App\Models\Cart::where('user_id', Auth::id())->with('product')->get();
                        }
                    @endphp
                    
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between align-items-center small">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-gold fw-bold">{{ $item->quantity }}x</span>
                                <span class="text-muted text-truncate" style="max-width: 150px;">{{ $item->product->name }}</span>
                            </div>
                            <span class="text-white">${{ number_format($item->quantity * $item->product->price, 0) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <hr class="border-dark my-4">
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small uppercase">Subtotal</span>
                        <span class="text-white">${{ number_format($cartItems->sum(fn($i) => $i->quantity * $i->product->price), 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small uppercase">Shipping</span>
                        <span class="text-gold small fw-bold">Complimentary</span>
                    </div>
                    
                    <hr class="border-dark my-4">
                    
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 fw-bold">Total</span>
                        <span class="fs-4 fw-bold text-gold">${{ number_format($cartItems->sum(fn($i) => $i->quantity * $i->product->price), 0) }}</span>
                    </div>

                    <button class="btn btn-premium w-100 py-3 mt-2" onclick="placeOrder()">
                        <i class="bi bi-shield-lock me-2"></i> Complete Purchase
                    </button>
                    
                    <div class="mt-4 text-center">
                        <p class="text-muted small mb-0"><i class="bi bi-patch-check-fill text-gold me-2"></i> Authorized Retailer Guarantee</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function placeOrder() {
    notyf.success('Processing your secure payment...');
    setTimeout(() => {
        notyf.success('Order placed successfully! Redirecting...');
        setTimeout(() => window.location.href = "{{ route('home') }}", 2000);
    }, 2000);
}
</script>
@endsection
