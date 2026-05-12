@extends('layouts.app')

@section('content')
@php $u = auth()->user(); @endphp
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        @if($u->profile_photo_url)
            <img src="{{ $u->profile_photo_url }}" alt="{{ $u->username }}" class="dashboard-header-avatar">
        @else
            <div class="dashboard-header-avatar dashboard-header-avatar-fallback">
                {{ strtoupper(substr($u->first_name, 0, 1) . substr($u->last_name, 0, 1)) }}
            </div>
        @endif
        <h1 class="h4 mb-0 section-title">{{ $u->full_name }}</h1>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-primary" href="{{ route('blogs.create') }}">Create Blog</a>
        <a class="btn btn-outline-secondary" href="{{ route('user.manage') }}">Manage your Blogs</a>
    </div>
</div>

<form class="card card-body mb-4">
    <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search blogs"></div>
        <div class="col-md-3">
            <select class="form-select" name="barangay">
                <option value="">All barangays</option>
                @foreach($barangays as $b)<option value="{{ $b }}" @selected(request('barangay')===$b)>{{ $b }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="category_main">
                <option value="">All Categories</option>
                @foreach($categoryMains as $c)<option value="{{ $c }}" @selected(request('category_main')===$c)>{{ $c }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
    </div>
</form>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span>Published Blogs</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($posts as $post)
                    <div class="col-md-6">
                        <div class="border rounded p-3 position-relative blog-click-card">
                            @if($post->image_path)
                                <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->location_name }}"
                                     class="w-100 rounded mb-2 blog-click-card-image" style="height:130px; object-fit:cover;">
                            @endif
                            <div class="fw-semibold section-title">{{ $post->location_name }}</div>
                            <small class="muted">{{ $post->barangay }}</small><br>
                            <small class="muted">Posted by: {{ $post->user->username }}</small><br>
                            <small class="muted">Rating: {{ str_repeat('★', (int) $post->rating) }}</small><br>
                            <a class="btn btn-sm btn-outline-primary mt-2 position-relative z-1" href="{{ route('blogs.show',$post) }}">View</a>
                            <a class="stretched-link" href="{{ route('blogs.show',$post) }}" aria-label="Open {{ $post->location_name }} details"></a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('blogs.index') }}">See More</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Your Recent Blogs</div>
            <div class="list-group list-group-flush">
                @foreach($myPosts as $post)
                    <a class="list-group-item list-group-item-action" href="{{ route('blogs.show',$post) }}">
                        {{ $post->location_name }} · {{ str_repeat('★', (int) $post->rating) }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="card">
            <div class="card-header">Recent Blogs Uploaded</div>
            <div class="list-group list-group-flush">
                @foreach($recentUploadedPosts as $post)
                    <a class="list-group-item list-group-item-action" href="{{ route('blogs.show',$post) }}">
                        {{ $post->location_name }} · {{ str_repeat('★', (int) $post->rating) }}<br>
                        <small class="muted">Posted by: {{ $post->user->username }}</small>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

