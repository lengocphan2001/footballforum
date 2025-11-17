<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with(['user', 'comments.user', 'likes'])
            ->withCount('comments', 'likes')
            ->latest()
            ->paginate(10);

        // Thống kê diễn đàn
        $stats = [
            'total_posts' => Post::count(),
            'total_comments' => \App\Models\Comment::count(),
            'total_users' => \App\Models\User::count(),
            'latest_user' => \App\Models\User::latest()->first(),
        ];

        return view('posts.index', compact('posts', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
        ]);

        return redirect()->route('posts.show', $post->slug)->with('success', 'Đăng bài thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $post = Post::with(['user', 'comments.user', 'likes'])
            ->withCount('comments', 'likes')
            ->where('slug', $slug)
            ->firstOrFail();

        $isLiked = Auth::check() ? $post->isLikedBy(Auth::user()) : false;

        // Lấy danh sách bài viết mới nhất (tối đa 5, loại trừ bài viết hiện tại)
        $recentPosts = Post::with(['user'])
            ->withCount('comments', 'likes')
            ->where('id', '!=', $post->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('posts.show', compact('post', 'isLiked', 'recentPosts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        if ($post->user_id !== Auth::id()) {
            return redirect()->route('posts.index')->with('error', 'Bạn không có quyền chỉnh sửa bài viết này.');
        }

        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        if ($post->user_id !== Auth::id()) {
            return redirect()->route('posts.index')->with('error', 'Bạn không có quyền chỉnh sửa bài viết này.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
        ]);

        return redirect()->route('posts.show', $post->slug)->with('success', 'Cập nhật bài viết thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        if ($post->user_id !== Auth::id()) {
            return redirect()->route('posts.index')->with('error', 'Bạn không có quyền xóa bài viết này.');
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Xóa bài viết thành công!');
    }
}
