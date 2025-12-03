@extends('layouts.app-bootstrap')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card shadow-lg p-4 border-0" style="width: 100%; max-width: 650px; border-radius: 14px;">

        {{-- TITLE --}}
        <h3 class="text-center fw-bold mb-1">Create an Account</h3>
        <p class="text-center text-muted mb-4">Register as a patient to book appointments</p>

        {{-- DISPLAY ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger small">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- REGISTRATION FORM --}}
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="row">

                {{-- Full Name --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" required>
                    </div>
                </div>

                {{-- Email --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" required>
                    </div>
                </div>

                {{-- Phone Number --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-phone"></i></span>
                        <input type="text" name="phone_number" class="form-control"
                               value="{{ old('phone_number') }}" required>
                    </div>
                </div>

                {{-- Address --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Address</label>
                    <input type="text" name="address" class="form-control"
                           value="{{ old('address') }}">
                </div>

                {{-- Birthdate --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Birthdate</label>
                    <input type="date" name="birthdate" class="form-control"
                           value="{{ old('birthdate') }}">
                </div>

                {{-- Sex --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Sex</label>
                    <select name="sex" id="sex" class="form-select" required>
                        <option value="">-- Select --</option>
                        <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('sex') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                {{-- PWD --}}
                <div class="col-md-12 form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="is_pwd" name="is_pwd">
                    <label class="form-check-label" for="is_pwd">
                        PWD (Person With Disability)
                    </label>
                </div>

                {{-- Pregnant (Females Only) --}}
                <div class="col-md-12 form-check mb-3" id="pregnant_box" style="display: none;">
                    <input type="checkbox" class="form-check-input" id="is_pregnant" name="is_pregnant">
                    <label class="form-check-label" for="is_pregnant">
                        Pregnant
                    </label>
                </div>

                {{-- Password --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>

                {{-- Confirm Password --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <button class="btn btn-primary w-100 py-2 fw-semibold mb-2">
                Register
            </button>

            {{-- Already Have Account --}}
            <div class="text-center small">
                <span class="text-muted">Already have an account?</span>
                <a href="{{ route('login') }}" class="fw-semibold">Login</a>
            </div>

        </form>

    </div>
</div>

<script>
document.getElementById('sex').addEventListener('change', function () {
    document.getElementById('pregnant_box').style.display =
        (this.value === 'Female') ? 'block' : 'none';
});
</script>
@endsection
