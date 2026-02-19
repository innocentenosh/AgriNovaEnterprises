<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostAdminController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService,
    ) {}

    public function index(Request $request): View
    {
        $posts = Post::with(['author', 'category', 'featuredImage'])
            ->when($request->status,   fn($q, $s) => $q->where('status', $s))
            ->when($request->category, fn($q, $c) => $q->where('category_id', $c))
            ->when($request->search,   fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()
            ->paginate(20);

        $categories = Category::ofType('post')->active()->orderBy('name')->get();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::ofType('post')->active()->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = auth()->id();

        // Auto-set published_at when publishing without a specific date
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $media = $this->mediaService->upload($request->file('featured_image'), 'posts');
            $data['featured_image_id'] = $media->id;
        }

        $tags = $data['tags'] ?? [];
        unset($data['tags'], $data['featured_image']);

        $post = Post::create($data);
        if ($tags) $post->tags()->sync($tags);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        $categories = Category::ofType('post')->active()->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $post->load(['featuredImage', 'tags', 'seoMeta']);
        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();

        // Auto-set published_at when publishing without a specific date
        if ($data['status'] === 'published' && empty($data['published_at']) && !$post->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $media = $this->mediaService->upload($request->file('featured_image'), 'posts');
            $data['featured_image_id'] = $media->id;
        }

        $tags = $data['tags'] ?? null;
        unset($data['tags'], $data['featured_image']);

        $post->update($data);
        if ($tags !== null) $post->tags()->sync($tags);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        return redirect()->route('admin.posts.index')
            ->with('success', 'Post deleted.');
    }

    public function publish(Post $post): RedirectResponse
    {
        $post->update([
            'status'       => 'published',
            'published_at' => $post->published_at ?? now(),
        ]);
        return back()->with('success', '"' . $post->title . '" published successfully.');
    }

    public function unpublish(Post $post): RedirectResponse
    {
        $post->update(['status' => 'draft']);
        return back()->with('success', '"' . $post->title . '" moved to drafts.');
    }
}