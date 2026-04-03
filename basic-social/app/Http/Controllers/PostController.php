<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('feed.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:280',
        ]);

        Post::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return redirect('/')->with('success', 'Gönderi paylaşıldı.');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403, 'Bu gönderiyi silme yetkiniz yok.');
        }

        $post->delete();

        return redirect()->back()->with('success', 'Gönderi silindi.');
    }
}
