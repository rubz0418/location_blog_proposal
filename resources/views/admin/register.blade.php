@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
    <h1 class="h4 mb-0 section-title">Admin Registration</h1>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.register.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label">First name</label>
                <input class="form-control" name="first_name" value="{{ old('first_name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Last name</label>
                <input class="form-control" name="last_name" value="{{ old('last_name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Username</label>
                <input class="form-control" name="username" value="{{ old('username') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Role</label>
                <select class="form-select" name="role" required>
                    <option value="user" @selected(old('role')==='user')>User</option>
                    <option value="admin" @selected(old('role')==='admin')>Admin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <div class="password-wrap">
                    <input id="admin_register_password" class="form-control" type="password" name="password" required>
                    <button type="button" class="password-toggle" data-target="admin_register_password" aria-label="Show password">
                        <span aria-hidden="true">👁</span>
                    </button>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm password</label>
                <div class="password-wrap">
                    <input id="admin_register_password_confirmation" class="form-control" type="password" name="password_confirmation" required>
                    <button type="button" class="password-toggle" data-target="admin_register_password_confirmation" aria-label="Show password">
                        <span aria-hidden="true">👁</span>
                    </button>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-primary">Register Account</button>
            </div>
        </form>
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

