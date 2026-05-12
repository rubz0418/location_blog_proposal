<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
@php
    $authUser = auth()->user();
    $homeRoute = $authUser
        ? ($authUser->role === 'admin' ? route('admin.dashboard') : route('user.dashboard'))
        : route('home');
@endphp

<nav class="navbar navbar-dark bg-primary">
    <div class="container nav-shell position-relative">
        <button class="menu-icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#appMenu" aria-controls="appMenu" aria-label="Open menu">
            <span class="menu-icon-line"></span>
            <span class="menu-icon-line"></span>
            <span class="menu-icon-line"></span>
        </button>

        <a class="navbar-brand centered-brand text-center text-decoration-none" href="{{ $homeRoute }}">
            <div class="d-flex align-items-center justify-content-center gap-2">
                <img src="{{ asset('images/hinunangan-logo.svg') }}" alt="Hinunangan Logo" class="brand-logo">
                <span class="brand-title">Hinunangan Location Blog</span>
            </div>
            <div class="brand-tagline">Create, discover, and manage blogs in a clean flow.</div>
        </a>

        <div class="ms-auto">
            @auth
                <a href="{{ route('user.profile') }}" class="profile-circle-link" aria-label="User profile">
                    @if($authUser->profile_photo_url)
                        <img src="{{ $authUser->profile_photo_url }}" alt="{{ $authUser->username }}" class="profile-circle-img">
                    @else
                        <span class="profile-circle-fallback">
                            {{ strtoupper(substr($authUser->first_name, 0, 1) . substr($authUser->last_name, 0, 1)) }}
                        </span>
                    @endif
                </a>
            @else
                <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-light" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-sm btn-outline-light" href="{{ route('register') }}">Register</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="appMenu" aria-labelledby="appMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="appMenuLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="list-group list-group-flush">
            @if(auth()->check())
                <a href="{{ $homeRoute }}" class="list-group-item list-group-item-action">Home</a>
                @if($authUser->role === 'admin')
                    <a href="{{ route('admin.posts') }}" class="list-group-item list-group-item-action">My Blogs</a>
                @else
                    <a href="{{ route('user.manage') }}" class="list-group-item list-group-item-action">My Blogs</a>
                @endif
                <a href="{{ route('blogs.index') }}" class="list-group-item list-group-item-action">Explore Blogs</a>
                <a href="{{ route('about') }}" class="list-group-item list-group-item-action">About</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button class="btn btn-outline-danger w-100">Logout</button>
                </form>
            @else
                <a href="{{ route('home') }}" class="list-group-item list-group-item-action">Home</a>
                <a href="{{ route('blogs.index') }}" class="list-group-item list-group-item-action">Explore Blogs</a>
                <a href="{{ route('about') }}" class="list-group-item list-group-item-action">About</a>
                <a href="{{ route('login') }}" class="list-group-item list-group-item-action">Login</a>
                <a href="{{ route('register') }}" class="list-group-item list-group-item-action">Register</a>
            @endif
        </div>
    </div>
</div>

<main class="container py-4">
    @php
        $routeName = request()->route()?->getName();
        $showBack = !in_array($routeName, ['home', 'user.dashboard', 'admin.dashboard'], true);
        $backUrl = url()->previous();
    @endphp
    @if($showBack)
        <div class="mb-3 d-flex">
            <a href="{{ $backUrl }}" class="back-icon" aria-label="Back"
               onclick="event.preventDefault(); if (window.history.length > 1) { history.back(); } else { window.location.href='{{ route('blogs.index') }}'; }">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

