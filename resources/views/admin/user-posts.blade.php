@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Blogs by {{ $user->username }}</h1>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Location</th><th>Barangay</th><th>Rating</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>{{ $post->location_name }}</td>
                    <td>{{ $post->barangay }}</td>
                    <td>{{ str_repeat('★', (int) $post->rating) }}</td>
                    <td class="d-flex gap-1">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('blogs.show',$post) }}">View</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('blogs.edit',$post) }}">Edit</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4">No blogs.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $posts->links() }}</div>
@endsection

