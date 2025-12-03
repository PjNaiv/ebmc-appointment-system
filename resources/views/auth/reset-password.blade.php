@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 450px; border-radius: 12px;">

        <h3 class="text-center fw-bold mb-2">Reset Password</h3>
        <p class="text-center text-muted mb-4">
            Enter your new password below.
        </p>

        {{-- ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger small">
                @foreach ($errors->all() as $error)
                    • {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" class="form-control" name="email"
                       value="{{ old('email', $request->email) }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">New Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Confirm Password</label>
                <input type="password" class="form-control" name="password_confirmation" required>
            </div>

            <button class="btn btn-primary w-100 py-2 fw-semibold">
                Reset Password
            </button>
        </form>

    </div>
</div>
@endsection
