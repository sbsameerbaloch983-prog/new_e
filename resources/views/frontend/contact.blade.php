@extends('layouts.frontend')

@section('title', 'Contact Us | STARLUXE Concierge')

@section('content')

<section class="py-5 mt-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-5">
                <h6 class="text-gold text-uppercase ls-3 mb-3">Concierge Service</h6>
                <h1 class="display-3 fw-bold mb-4">We are at your <br> <span class="text-gold">Service</span></h1>
                <p class="text-muted mb-5">Whether you have a question about a specific piece or need assistance with your order, our dedicated team is here to help you.</p>
                
                <div class="d-flex flex-column gap-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="glass-card p-3 rounded-circle"><i class="bi bi-geo-alt fs-4 text-gold"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Global Headquarters</h6>
                            <p class="text-muted mb-0 small">5th Avenue, New York, NY 10022</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="glass-card p-3 rounded-circle"><i class="bi bi-telephone fs-4 text-gold"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">24/7 VIP Line</h6>
                            <p class="text-muted mb-0 small">+1 (800) STAR-LUXE</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="glass-card p-3 rounded-circle"><i class="bi bi-envelope fs-4 text-gold"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Support</h6>
                            <p class="text-muted mb-0 small">concierge@starluxe.com</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="glass-card p-5 shadow-lg">
                    <form>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Full Name</label>
                                <input type="text" class="form-control bg-dark border-dark text-white p-3" placeholder="John Doe">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Email Address</label>
                                <input type="email" class="form-control bg-dark border-dark text-white p-3" placeholder="john@example.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Subject</label>
                                <select class="form-select bg-dark border-dark text-white p-3">
                                    <option>General Inquiry</option>
                                    <option>Order Assistance</option>
                                    <option>Product Sourcing</option>
                                    <option>Private Viewing</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Your Message</label>
                                <textarea class="form-control bg-dark border-dark text-white p-3" rows="5" placeholder="How can we assist you today?"></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-premium w-100 py-3">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
