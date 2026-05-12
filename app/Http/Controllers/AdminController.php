<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showRegister()
    {
        return view('admin.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'role' => ['required', 'in:admin,user'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'Account registered successfully.');
    }

    public function dashboard()
    {
        $usersMonthly = User::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count")
            ->where('role', 'user')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $postsDaily = Post::selectRaw('DATE(created_at) as day, COUNT(*) as count')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('admin.dashboard', [
            'usersCount' => User::where('role', 'user')->count(),
            'postsCount' => Post::count(),
            'usersMonthly' => $usersMonthly,
            'postsDaily' => $postsDaily,
        ]);
    }

    public function users()
    {
        $users = User::withCount('posts')->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function userPosts(User $user)
    {
        $posts = $user->posts()->latest()->paginate(12);
        return view('admin.user-posts', compact('user', 'posts'));
    }

    public function posts()
    {
        $posts = Post::with('user')->latest()->paginate(15);
        return view('admin.posts', compact('posts'));
    }
}
