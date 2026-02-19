<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagAdminController extends Controller {
    public function index() {
        $tags = Tag::withCount('posts')->orderBy('name')->paginate(30);
        return view('admin.tags.index', compact('tags'));
    }
    public function create() { return view('admin.tags.create'); }
    public function store(Request $request) {
        $request->validate(['name'=>'required|max:100|unique:tags,name']);
        Tag::create(['name' => $request->name]);
        return redirect()->route('admin.tags.index')->with('success', 'Tag created.');
    }
    public function edit(Tag $tag) { return view('admin.tags.edit', compact('tag')); }
    public function update(Request $request, Tag $tag) {
        $request->validate(['name'=>'required|max:100|unique:tags,name,'.$tag->id]);
        $tag->update(['name' => $request->name]);
        return redirect()->route('admin.tags.index')->with('success', 'Tag updated.');
    }
    public function destroy(Tag $tag) {
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('success', 'Tag deleted.');
    }
}
