@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Register</h1>
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">First name</label>
                        <input name="first_name" value="{{ old('first_name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last name</label>
                        <input name="last_name" value="{{ old('last_name') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Gmail / Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Username</label>
                        <input name="username" value="{{ old('username') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Profile Picture (optional)</label>
                        <input type="file" name="profile_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Create Password</label>
                        <div class="password-wrap">
                            <input id="register_password" type="password" name="password" class="form-control" required>
                            <button type="button" class="password-toggle" data-target="register_password" aria-label="Show password">
                                <span aria-hidden="true">👁</span>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <div class="password-wrap">
                            <input id="register_password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                            <button type="button" class="password-toggle" data-target="register_password_confirmation" aria-label="Show password">
                                <span aria-hidden="true">👁</span>
                            </button>
                        </div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.password-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
});
</script>
@endpush

