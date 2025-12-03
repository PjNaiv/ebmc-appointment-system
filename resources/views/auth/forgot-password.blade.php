@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 450px; border-radius: 12px;">

        <h3 class="text-center fw-bold mb-2">Forgot Password</h3>
        <p class="text-center text-muted mb-4">
            Enter your email and we will send you a password reset link.
        </p>

        {{-- SESSION STATUS --}}
        @if (session('status'))
            <div class="alert alert-success small">
                {{ session('status') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger small">
                @foreach ($errors->all() as $error)
                    • {{ $error }} <br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       required autofocus>
            </div>

            <button class="btn btn-primary w-100 py-2 fw-semibold">
                Send Password Reset Link
            </button>

            <div class="text-center mt-3 small">
                <a href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
