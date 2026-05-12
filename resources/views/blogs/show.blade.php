@extends('layouts.app')

@section('content')
@php
    $canEdit = auth()->check() && (auth()->user()->role === 'admin' || (int) auth()->id() === (int) $post->user_id);
    $canInteract = auth()->check() && auth()->id() !== $post->user_id;
@endphp
<div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-3">
    <div>
        <h1 class="h4 mb-0">{{ $post->location_name }}</h1>
        <div class="text-secondary">{{ $post->barangay }} · {{ $post->category_main }} / {{ $post->category_sub }}</div>
    </div>
    <div class="post-actions d-flex gap-2">
        @if($canEdit)
                <a class="btn btn-sm btn-outline-primary" href="{{ route('blogs.edit', $post->id) }}">Edit</a>
                <form method="POST" action="{{ route('blogs.destroy',$post) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this blog?')">Delete</button>
                </form>
        @endif
    </div>
</div>
<div class="card shadow-sm">
    @if($post->image_path)
        <img src="{{ asset('storage/'.$post->image_path) }}" class="card-img-top" style="max-height:420px;object-fit:cover;" alt="">
    @endif
    <div class="card-body">
        <p class="mb-1"><strong>Rating:</strong> {{ str_repeat('★', (int) $post->rating) }} @if($post->ratings->count()) <span class="text-secondary">({{ $post->ratings->count() }} rating{{ $post->ratings->count() === 1 ? '' : 's' }})</span>@endif</p>
        <p class="mb-2"><strong>Author:</strong> {{ $post->user->username }}</p>
        <p class="mb-2 text-secondary">
            <strong>Created:</strong> {{ $post->created_at?->format('F d, Y h:i A') }}
        </p>
        <p style="white-space:pre-wrap">{{ $post->content }}</p>
    </div>
</div>
@if($canInteract)
    <div class="row g-4 mt-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Rate this blog</h2>
                    <form method="POST" action="{{ route('blogs.rate', $post) }}" class="mt-3">
                        @csrf
                        <div class="rating-stars">
                            @for($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star{{ $i }}" name="value" value="{{ $i }}" @checked(old('value', $userRating) == $i)>
                                <label for="star{{ $i }}" title="{{ $i }} stars">★</label>
                            @endfor
                        </div>
                        @error('value')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                        <button class="btn btn-primary btn-sm mt-3">{{ $userRating ? 'Update rating' : 'Submit rating' }}</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Post a comment</h2>
                    <form method="POST" action="{{ route('blogs.comment', $post) }}" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <textarea name="body" rows="4" class="form-control" placeholder="Write your comment...">{{ old('body') }}</textarea>
                            @error('body')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-primary btn-sm">Post comment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
<div class="card shadow-sm mt-4">
    <div class="card-body">
        <h2 class="h5 mb-3">Comments ({{ $post->comments->count() }})</h2>
        @if($post->comments->isEmpty())
            <div class="text-muted">No comments yet. Be the first to share your thoughts.</div>
        @else
            <div class="list-group">
                @foreach($post->comments as $comment)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $comment->user->username }}</strong>
                                <div class="small text-secondary">{{ $comment->created_at?->format('F d, Y h:i A') }}</div>
                            </div>
                        </div>
                        <p class="mt-2 mb-0" style="white-space:pre-wrap">{{ $comment->body }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .rating-stars {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: 0.25rem;
        font-size: 1.75rem;
        align-items: center;
    }

    .rating-stars input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .rating-stars label {
        cursor: pointer;
        color: #d0d5dd;
        transition: color .15s ease, transform .15s ease;
        user-select: none;
    }

    .rating-stars label:hover,
    .rating-stars label:hover ~ label,
    .rating-stars input:checked ~ label {
        color: #f59e0b;
        transform: scale(1.05);
    }
</style>
@endpush

