@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow-lg p-4 text-center" style="max-width: 500px; width: 100%; border-radius: 12px;">

        <h3 class="fw-bold mb-3">Verify Your Email</h3>
        <p class="text-muted">
            Before continuing, please check your email for a verification link.
            If you didn’t receive it, click below to request another.
        </p>

        {{-- Status --}}
        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success small">
                A new verification link has been sent to your email address.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
            @csrf
            <button class="btn btn-primary w-100 fw-semibold">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="btn btn-outline-secondary w-100">
                Log Out
            </button>
        </form>

    </div>
</div>
@endsection
