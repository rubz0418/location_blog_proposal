<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\BlogOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function about()
    {
        return view('about');
    }

    public function profile(Request $request)
    {
        return view('user.profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $user = $request->user();
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $path = $request->file('profile_photo')->store('profiles', 'public');
        $user->update(['profile_photo_path' => $path]);

        return back()->with('status', 'Profile picture updated.');
    }

    public function user(Request $request)
    {
        $user = $request->user();
        abort_if($user->role !== 'user', 403);

        $query = Post::with('user')->latest();
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('location_name', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%{$q}%"));
            });
        }
        if ($request->filled('barangay')) {
            $query->where('barangay', $request->string('barangay'));
        }
        if ($request->filled('category_main')) {
            $query->where('category_main', $request->string('category_main'));
        }

        return view('user.dashboard', [
            'posts' => $query->take(6)->get(),
            'recentUploadedPosts' => Post::with('user')
                ->where('user_id', '!=', $user->id)
                ->latest()
                ->limit(6)
                ->get(),
            'myPosts' => $user->posts()->latest()->take(10)->get(),
            'barangays' => BlogOptions::barangays(),
            'categoryMains' => array_keys(BlogOptions::categories()),
        ]);
    }

    public function manage(Request $request)
    {
        abort_if($request->user()->role !== 'user', 403);
        return view('user.manage', [
            'posts' => $request->user()->posts()->latest()->paginate(10),
        ]);
    }
}
