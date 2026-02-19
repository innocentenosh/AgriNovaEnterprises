<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->latest('published_at')
            ->paginate(12);

        $categories = Category::ofType('post')
            ->active()
            ->withCount('posts')
            ->get();

        $tags = Tag::withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(20)
            ->get();

        return view('public.blog.index', compact('posts', 'categories', 'tags'));
    }

    public function show(Post $post)
    {
        abort_if(!$post->isPublished(), 404);

        $post->incrementViews();
        $post->load(['author', 'category', 'tags', 'featuredImage', 'approvedComments']);

        $related = Post::with(['author', 'featuredImage'])
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn($q) => $q->where('category_id', $post->category_id))
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.blog.show', compact('post', 'related'));
    }

    public function byCategory(Category $category)
    {
        $posts = Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(12);

        $categories = Category::ofType('post')->active()->withCount('posts')->get();
        $tags = Tag::withCount('posts')->orderByDesc('posts_count')->limit(20)->get();

        return view('public.blog.index', compact('posts', 'category', 'categories', 'tags'));
    }

    public function byTag(Tag $tag)
    {
        $posts = Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->whereHas('tags', fn($q) => $q->where('tags.id', $tag->id))
            ->latest('published_at')
            ->paginate(12);

        $categories = Category::ofType('post')->active()->withCount('posts')->get();
        $tags = Tag::withCount('posts')->orderByDesc('posts_count')->limit(20)->get();

        return view('public.blog.index', compact('posts', 'tag', 'categories', 'tags'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $posts = Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->where(function ($q) use ($query) {
                $q->where('title',   'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('body',    'like', "%{$query}%");
            })
            ->latest('published_at')
            ->paginate(12);

        return view('public.blog.index', compact('posts', 'query'));
    }

    public function storeComment(Request $request, Post $post)
    {
        abort_if(!$post->allow_comments, 403);

        $request->validate([
            'author_name'  => 'required|max:100',
            'author_email' => 'required|email',
            'body'         => 'required|max:2000',
        ]);

        Comment::create([
            'post_id'      => $post->id,
            'author_name'  => $request->author_name,
            'author_email' => $request->author_email,
            'body'         => $request->body,
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
        ]);

        return back()->with('success', 'Your comment has been submitted and is awaiting moderation.');
    }
}