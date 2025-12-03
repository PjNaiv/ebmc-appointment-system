@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 450px; border-radius: 12px;">

        <h3 class="text-center fw-bold mb-2">Confirm Password</h3>
        <p class="text-center text-muted mb-4">
            This is a secure area of the application.  
            Please confirm your password before continuing.
        </p>

        {{-- Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger small">
                @foreach ($errors->all() as $error)
                    • {{ $error }} <br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" name="password" required autofocus>
            </div>

            <button class="btn btn-primary w-100 py-2 fw-semibold">
                Confirm
            </button>
        </form>

    </div>
</div>
@endsection
