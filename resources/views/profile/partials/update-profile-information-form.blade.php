<section>
    <h4 class="fw-bold text-dark mb-1">Profile Information</h4>
    <p class="text-muted small mb-4">Update your account’s profile information and email address.</p>

    {{-- Email verification resend --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- UPDATE PROFILE FORM --}}
    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label class="form-label fw-semibold">Name</label>
            <input id="name" name="name" type="text"
                   class="form-control"
                   value="{{ old('name', $user->name) }}" required autofocus>
            @error('name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input id="email" name="email" type="email"
                   class="form-control"
                   value="{{ old('email', $user->email) }}" required>
            @error('email')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning mt-2">
                    Your email address is unverified.
                    <button form="send-verification" class="btn btn-link p-0">
                        Click here to re-send verification email.
                    </button>
                </div>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success small mt-2">
                        A new verification link has been sent to your email address.
                    </div>
                @endif
            @endif
        </div>

        <button class="btn btn-primary px-4">Save</button>

        @if (session('status') === 'profile-updated')
            <span class="text-success small ms-2">Saved.</span>
        @endif
    </form>
</section>
