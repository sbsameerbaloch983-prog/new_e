@extends('layouts.frontend')

@section('title', 'Your Cart | STARLUXE')

@section('content')

<section class="py-5 mt-5">
    <div class="container py-5">
        <h1 class="display-4 fw-bold mb-5">Shopping <span class="text-gold">Cart</span></h1>

        @if(count($cartItems) > 0)
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="glass-card p-4">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-muted small text-uppercase ls-1">
                                    <th class="border-dark pb-3">Product</th>
                                    <th class="border-dark pb-3 text-center">Price</th>
                                    <th class="border-dark pb-3 text-center">Quantity</th>
                                    <th class="border-dark pb-3 text-end">Subtotal</th>
                                    <th class="border-dark pb-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr id="cart-item-{{ $item->id }}">
                                    <td class="border-dark py-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ asset($item->product->thumbnail) }}" alt="{{ $item->product->name }}" class="rounded-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                            <div>
                                                <h6 class="mb-1 fw-bold">{{ $item->product->name }}</h6>
                                                <p class="mb-0 text-muted small">{{ $item->product->brand->name ?? 'Luxury Brand' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="border-dark text-center">${{ number_format($item->product->price, 0) }}</td>
                                    <td class="border-dark text-center">
                                        <div class="input-group input-group-sm mx-auto" style="width: 100px;">
                                            <button class="btn btn-outline-secondary border-dark" onclick="updateCart({{ $item->id }}, -1)">-</button>
                                            <input type="text" class="form-control bg-transparent border-dark text-white text-center" value="{{ $item->quantity }}" readonly>
                                            <button class="btn btn-outline-secondary border-dark" onclick="updateCart({{ $item->id }}, 1)">+</button>
                                        </div>
                                    </td>
                                    <td class="border-dark text-end fw-bold" id="subtotal-{{ $item->id }}">${{ number_format($item->quantity * $item->product->price, 0) }}</td>
                                    <td class="border-dark text-end">
                                        <button class="btn btn-link text-muted hover-gold p-0" onclick="removeItem({{ $item->id }})">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card p-4 sticky-top" style="top: 100px;">
                    <h4 class="fw-bold mb-4">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="cart-total">${{ number_format($cartItems->sum(fn($i) => $i->quantity * $i->product->price), 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-gold fw-bold">Complimentary</span>
                    </div>
                    <hr class="border-dark my-4">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 fw-bold">Total</span>
                        <span class="fs-4 fw-bold text-gold" id="cart-final-total">${{ number_format($cartItems->sum(fn($i) => $i->quantity * $i->product->price), 0) }}</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-premium w-100 py-3">Proceed to Checkout</a>
                    <div class="mt-4 pt-3 border-top border-dark text-center">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" height="20" class="me-3 opacity-50">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="20" class="me-3 opacity-50">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" height="20" class="opacity-50">
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5 glass-card">
            <i class="bi bi-bag-x display-1 text-muted"></i>
            <h2 class="mt-4">Your cart is empty</h2>
            <p class="text-muted mb-5">Discover our latest collections and find something extraordinary.</p>
            <a href="{{ route('shop') }}" class="btn btn-premium px-5">Go to Shop</a>
        </div>
        @endif
    </div>
</section>

@endsection

@section('scripts')
<script>
function updateCart(cartId, delta) {
    let input = $('#cart-item-' + cartId).find('input');
    let newQty = parseInt(input.val()) + delta;
    if (newQty < 1) return;

    $.ajax({
        url: "{{ route('cart.update') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            cart_id: cartId,
            quantity: newQty
        },
        success: function(response) {
            if(response.status === 'success') {
                input.val(newQty);
                $('#subtotal-' + cartId).text('$' + response.subtotal);
                $('#cart-total, #cart-final-total').text('$' + response.total);
            }
        }
    });
}

function removeItem(cartId) {
    if(confirm('Remove this item from your cart?')) {
        $.ajax({
            url: "{{ route('cart.remove') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                cart_id: cartId
            },
            success: function(response) {
                if(response.status === 'success') {
                    $('#cart-item-' + cartId).fadeOut(300, function() {
                        $(this).remove();
                        if($('tbody tr').length === 0) {
                            location.reload();
                        }
                    });
                    $('#cart-count').text(response.cart_count);
                    $('#cart-total, #cart-final-total').text('$' + response.total);
                }
            }
        });
    }
}
</script>
@endsection
