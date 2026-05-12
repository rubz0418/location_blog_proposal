@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
    <h1 class="h4 mb-0">Manage Your Blogs</h1>
    <a class="btn btn-primary" href="{{ route('blogs.create') }}">Create Blog</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Location</th><th>Barangay</th><th>Category</th><th>Rating</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>{{ $post->location_name }}</td>
                    <td>{{ $post->barangay }}</td>
                    <td>{{ $post->category_main }} / {{ $post->category_sub }}</td>
                    <td>{{ str_repeat('★', (int) $post->rating) }}</td>
                    <td class="d-flex gap-1">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('blogs.show',$post) }}">View</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('blogs.edit',$post) }}">Edit</a>
                        <form method="POST" action="{{ route('blogs.destroy',$post) }}">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this blog?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">No blogs yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $posts->links() }}</div>
@endsection

