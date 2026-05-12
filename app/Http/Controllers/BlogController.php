<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Rating;
use App\Support\BlogOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index(Request $request)
    {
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

        return view('blogs.index', [
            'posts' => $query->paginate(12)->withQueryString(),
            'barangays' => BlogOptions::barangays(),
            'categoryMains' => array_keys(BlogOptions::categories()),
        ]);
    }

    public function show(Post $post)
    {
        $post->load([
            'user',
            'comments' => fn ($query) => $query->with('user')->latest(),
            'ratings',
        ]);

        $userRating = null;
        if (Auth::check()) {
            $userRating = Rating::where('user_id', Auth::id())
                ->where('post_id', $post->id)
                ->value('value');
        }

        return view('blogs.show', compact('post', 'userRating'));
    }

    public function rate(Request $request, Post $post)
    {
        $this->authorizeInteraction($post);

        $data = $request->validate([
            'value' => ['required', 'integer', 'between:1,5'],
        ]);

        Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'post_id' => $post->id],
            ['value' => $data['value']],
        );

        $post->rating = (int) round($post->ratings()->avg('value') ?: 0);
        $post->save();

        return back()->with('success', 'Your rating was saved.');
    }

    public function comment(Request $request, Post $post)
    {
        $this->authorizeInteraction($post);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return back()->with('success', 'Comment posted.');
    }

    public function create()
    {
        return view('blogs.form', [
            'post' => new Post(),
            'barangays' => BlogOptions::barangays(),
            'categories' => BlogOptions::categories(),
            'action' => route('blogs.store'),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['rating'] = 0;
        $data['image_path'] = $request->file('image')
            ? $request->file('image')->store('blogs', 'public')
            : null;

        $post = Post::create($data);
        return redirect()->route('blogs.show', $post)->with('success', 'Blog published.');
    }

    public function edit(Post $post)
    {
        $this->authorizeAccess($post);
        return view('blogs.form', [
            'post' => $post,
            'barangays' => BlogOptions::barangays(),
            'categories' => BlogOptions::categories(),
            'action' => route('blogs.update', $post),
            'method' => 'PUT',
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $this->authorizeAccess($post);
        $data = $this->validated($request, true);

        if ($request->file('image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            $data['image_path'] = $request->file('image')->store('blogs', 'public');
        }

        $post->update($data);
        return redirect()->route('blogs.show', $post)->with('success', 'Blog updated.');
    }

    public function destroy(Request $request, Post $post)
    {
        $this->authorizeAccess($post);
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
        $post->delete();

        return $request->user()->role === 'admin'
            ? redirect()->route('admin.posts')->with('success', 'Blog deleted.')
            : redirect()->route('user.manage')->with('success', 'Blog deleted.');
    }

    private function authorizeAccess(Post $post): void
    {
        $user = Auth::user();
        $isOwner = $user && ((int) $post->user_id === (int) $user->id);
        abort_unless($user && ($user->role === 'admin' || $isOwner), 403);
    }

    private function authorizeInteraction(Post $post): void
    {
        abort_if(Auth::id() === $post->user_id, 403);
    }

    private function validated(Request $request, bool $updating = false): array
    {
        return $request->validate([
            'location_name' => ['required', 'string', 'max:255'],
            'barangay' => ['required', Rule::in(BlogOptions::barangays())],
            'category_main' => ['required', 'string', 'max:255'],
            'category_sub' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => [$updating ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
