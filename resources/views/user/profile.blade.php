@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body p-4 p-lg-5">
        @if(session('status'))
            <div class="alert alert-success py-2 mb-3">{{ session('status') }}</div>
        @endif
        <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
            @if($user->profile_photo_url)
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->username }}" class="profile-avatar-lg">
            @else
                <div class="profile-avatar-lg profile-avatar-fallback">
                    {{ strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) }}
                </div>
            @endif
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
                    <div class="min-w-0">
                        <h1 class="h4 section-title mb-1">{{ $user->full_name }}</h1>
                        <div class="muted">{{ '@' . $user->username }}</div>
                    </div>
                    <form action="{{ route('user.profile.photo') }}" method="post" enctype="multipart/form-data" class="profile-photo-form ms-md-auto">
                        @csrf
                        <label class="btn btn-outline-primary btn-sm mb-0">
                            Edit Profile Picture
                            <input type="file" name="profile_photo" class="d-none" accept="image/jpeg,image/png,image/webp,image/jpg" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>
                @error('profile_photo')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="small muted">First Name</div>
                <div class="fw-semibold">{{ $user->first_name }}</div>
            </div>
            <div class="col-md-6">
                <div class="small muted">Last Name</div>
                <div class="fw-semibold">{{ $user->last_name }}</div>
            </div>
            <div class="col-md-6">
                <div class="small muted">Email</div>
                <div class="fw-semibold">{{ $user->email }}</div>
            </div>
            <div class="col-md-6">
                <div class="small muted">Username</div>
                <div class="fw-semibold">{{ $user->username }}</div>
            </div>
            <div class="col-md-6">
                <div class="small muted">Role</div>
                <div class="fw-semibold text-capitalize">{{ $user->role }}</div>
            </div>
            <div class="col-md-6">
                <div class="small muted">Account Created</div>
                <div class="fw-semibold">{{ $user->created_at?->format('F d, Y h:i A') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

