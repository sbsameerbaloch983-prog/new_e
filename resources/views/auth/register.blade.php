@extends('layouts.frontend')

@section('title', 'Join Now | STARLUXE Inner Circle')

@section('content')
<section class="py-5 mt-5 min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="fade-in">
                    <div class="glass-card p-5 shadow-2xl border-secondary border-opacity-10">
                        <div class="text-center mb-5">
                            <h6 class="text-ai text-uppercase ls-3 mb-3">Inner Circle</h6>
                            <h2 class="display-6 fw-bold mb-2 text-white">Join <span class="text-ai">Now</span></h2>
                            <p class="text-muted">Create your profile to access exclusive collections</p>
                        </div>
                        
                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label text-muted small text-uppercase fw-bold font-inter">Full Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                                    @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label text-muted small text-uppercase fw-bold font-inter">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
                                    @error('email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase fw-bold font-inter">Password</label>
                                    <input type="password" name="password" class="form-control" required placeholder="••••••••">
                                    @error('password') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label text-muted small text-uppercase fw-bold font-inter">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
                                </div>
                                
                                <div class="col-12 mt-5">
                                    <button type="submit" class="btn btn-premium w-100 py-3 mb-4 shadow-lg">Create My Account</button>
                                </div>
                            </div>
                        </form>
                        
                        <div class="text-center">
                            <p class="text-muted small">Already a member? <a href="{{ route('login') }}" class="text-ai fw-bold text-decoration-none">Sign In Instead</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
