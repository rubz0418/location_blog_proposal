@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="hero-panel p-4 p-lg-5">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="chip">Hinunangan</span>
                <span class="chip">Location-Based</span>
                <span class="chip">Community Blogs</span>
            </div>
            <h1 class="display-6 section-title mb-3">Minimal, modern, and local storytelling.</h1>
            <p class="muted mb-4">Share experiences and discover places by barangay, category, and rating in one clean platform.</p>
            <div class="d-flex gap-2">
                <a class="btn btn-primary" href="{{ route('blogs.index') }}">Explore Blogs</a>
                @guest
                    <a class="btn btn-outline-primary" href="{{ route('register') }}">Create Account</a>
                @endguest
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="h5 section-title">Why it feels fresh</h2>
                <p class="muted mb-0">Fast browsing, clean cards, sharp typography, and focused actions designed for teens and adults.</p>
            </div>
        </div>
    </div>
</div>
@endsection

