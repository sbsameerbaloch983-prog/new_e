@extends('layouts.frontend')

@section('title', 'Login | STARLUXE Member Access')

@section('content')
<section class="py-5 mt-5 min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="fade-in">
                    <div class="glass-card p-5 shadow-2xl border-secondary border-opacity-10">
                        <div class="text-center mb-5">
                            <h6 class="text-ai text-uppercase ls-3 mb-3">Member Access</h6>
                            <h2 class="display-6 fw-bold mb-2 text-white">Welcome <span class="text-ai">Back</span></h2>
                            <p class="text-muted">Enter your credentials to access your profile</p>
                        </div>
                        
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label text-muted small text-uppercase fw-bold font-inter">Email Address</label>
                                <input type="email" name="email" class="form-control" required autofocus placeholder="name@example.com">
                                @error('email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label text-muted small text-uppercase fw-bold mb-0 font-inter">Password</label>
                                    <a href="#" class="text-ai text-decoration-none small fw-bold">Forgot?</a>
                                </div>
                                <input type="password" name="password" class="form-control" required placeholder="••••••••">
                            </div>
                            
                            <div class="form-check mb-5">
                                <input class="form-check-input bg-dark border-secondary border-opacity-20" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted small" for="remember">Keep me signed in</label>
                            </div>
                            
                            <button type="submit" class="btn btn-premium w-100 py-3 mb-4 shadow-lg">Sign In to STARLUXE</button>
                        </form>
                        
                        <div class="text-center">
                            <p class="text-muted small">New to the family? <a href="{{ route('register') }}" class="text-ai fw-bold text-decoration-none">Create an Account</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
