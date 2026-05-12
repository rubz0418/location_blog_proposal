@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
    <h1 class="h4 mb-0 section-title">Explore Blogs</h1>
    @auth <a class="btn btn-primary" href="{{ route('blogs.create') }}">Create Blog</a> @endauth
</div>

<form class="card card-body mb-4">
    <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search"></div>
        <div class="col-md-3">
            <select class="form-select" name="barangay">
                <option value="">All Barangays</option>
                @foreach($barangays as $b)<option value="{{ $b }}" @selected(request('barangay')===$b)>{{ $b }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="category_main">
                <option value="">All Categories</option>
                @foreach($categoryMains as $c)<option value="{{ $c }}" @selected(request('category_main')===$c)>{{ $c }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Apply</button></div>
    </div>
</form>

<div class="row g-3">
    @forelse($posts as $post)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            @if($post->image_path)
                <img src="{{ asset('storage/'.$post->image_path) }}" class="card-img-top" style="height:180px;object-fit:cover;" alt="">
            @endif
            <div class="card-body">
                <h5 class="card-title section-title fs-5">{{ $post->location_name }}</h5>
                <p class="small muted mb-1">{{ $post->barangay }} · {{ $post->category_main }} / {{ $post->category_sub }}</p>
                <p class="small mb-2">Rating: {{ str_repeat('★', (int) $post->rating) }} · by {{ $post->user->username }}</p>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('blogs.show',$post) }}">View</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="alert alert-info">No blogs found.</div></div>
    @endforelse
</div>

<div class="mt-3">{{ $posts->links() }}</div>
@endsection

