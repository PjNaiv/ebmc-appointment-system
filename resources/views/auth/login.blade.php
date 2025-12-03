@extends('layouts.app-bootstrap')

@section('content')

<style>
    /* Soft hospital gradient background */
    body {
        background: linear-gradient(135deg, #e9f1ff, #f5f9ff);
    }

    .login-card {
        border-radius: 18px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        animation: fadeSlide 0.5s ease-out;
        background: #ffffff;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .input-group-text {
        background-color: #f1f3f5;
        border-right: none;
    }

    .form-control {
        border-left: none;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }

    .btn-primary {
        background: #007bff;
        font-size: 1rem;
        border-radius: 8px;
        transition: 0.2s;
    }

    .btn-primary:hover {
        background: #0059d1;
    }
</style>


{{-- ============================
      CENTERED LOGIN WRAPPER
============================= --}}
<div class="d-flex justify-content-center align-items-center vh-100 px-3">

    <div class="card login-card p-4 border-0 w-100" style="max-width: 420px;">

        {{-- LOGO + HEADER --}}
        <div class="text-center mb-3">
            <img src="{{ asset('images/ebmc-logo.jpg') }}" width="85" class="mb-2" style="border-radius: 50%;">
            
            <h3 class="fw-bold mb-0">EBMC Appointment System</h3>
            <p class="text-muted small">Secure Login Portal</p>
        </div>

        {{-- TITLE --}}
        <h4 class="text-center fw-bold mb-1">Welcome Back</h4>
        <p class="text-center text-muted mb-4">Please login to continue</p>

        {{-- ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger small">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- LOGIN FORM --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control"
                           required autofocus placeholder="Enter your email">
                </div>
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control"
                           required placeholder="Enter your password">
                </div>
            </div>

            {{-- Remember Me --}}
            <div class="form-check mb-3">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label small">Remember me</label>
            </div>

            {{-- LOGIN BUTTON --}}
            <button class="btn btn-primary w-100 py-2 fw-semibold">
                Login
            </button>

            {{-- Forgot Password --}}
            <div class="text-center mt-3 small">
                <a href="{{ route('password.request') }}" class="text-decoration-none">
                    Forgot your password?
                </a>
            </div>

            {{-- Register --}}
            <div class="text-center mt-2 small">
                <span class="text-muted">Don't have an account?</span>
                <a href="{{ route('register') }}" class="fw-semibold">Create one</a>
            </div>

        </form>
    </div>

</div>
@endsection
