@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Registered Users</h1>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Blogs</th><th></th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->posts_count }}</td>
                    <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.user.posts',$user) }}">View Blogs</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection

