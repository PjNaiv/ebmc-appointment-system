<section>
    <h4 class="fw-bold text-dark mb-1">Update Password</h4>
    <p class="text-muted small mb-4">Ensure your account uses a long, secure password.</p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label class="form-label fw-semibold">Current Password</label>
            <input type="password" name="current_password"
                   class="form-control" autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">New Password</label>
            <input type="password" name="password"
                   class="form-control" autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control">
            @error('password_confirmation', 'updatePassword')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary px-4">Save</button>

        @if (session('status') === 'password-updated')
            <span class="text-success small ms-2">Saved.</span>
        @endif
    </form>
</section>
