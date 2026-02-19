<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category; use App\Models\Project; use App\Models\Tag;
use App\Services\MediaService;
use Illuminate\Http\Request;

class ProjectAdminController extends Controller {
    public function __construct(private MediaService $media) {}
    public function index() {
        $projects = Project::with('featuredImage')->latest()->paginate(20);
        return view('admin.projects.index', compact('projects'));
    }
    public function create() {
        $categories = Category::ofType('project')->active()->get();
        $tags = Tag::orderBy('name')->get();
        return view('admin.projects.create', compact('categories', 'tags'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'title'=>'required|max:255','slug'=>'nullable|unique:projects,slug',
            'short_description'=>'nullable','description'=>'nullable',
            'client'=>'nullable|max:255','location'=>'nullable|max:255',
            'funder'=>'nullable|max:255','start_date'=>'nullable|date','end_date'=>'nullable|date',
            'status'=>'in:ongoing,completed,planned,suspended',
            'category_id'=>'nullable|exists:categories,id',
            'is_featured'=>'boolean','sort_order'=>'integer',
            'featured_image'=>'nullable|image|max:5120',
            'tags'=>'nullable|array','tags.*'=>'exists:tags,id',
        ]);
        if ($request->hasFile('featured_image')) {
            $data['featured_image_id'] = $this->media->upload($request->file('featured_image'), 'projects')->id;
        }
        $data['is_featured'] = $request->boolean('is_featured');
        $tags = $data['tags'] ?? [];
        unset($data['tags'], $data['featured_image']);
        $project = Project::create($data);
        if ($tags) $project->tags()->sync($tags);
        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }
    public function edit(Project $project) {
        $categories = Category::ofType('project')->active()->get();
        $tags = Tag::orderBy('name')->get();
        $project->load(['featuredImage','tags']);
        return view('admin.projects.edit', compact('project', 'categories', 'tags'));
    }
    public function update(Request $request, Project $project) {
        $data = $request->validate([
            'title'=>'required|max:255','slug'=>'nullable|unique:projects,slug,'.$project->id,
            'short_description'=>'nullable','description'=>'nullable',
            'client'=>'nullable|max:255','location'=>'nullable|max:255',
            'funder'=>'nullable|max:255','start_date'=>'nullable|date','end_date'=>'nullable|date',
            'status'=>'in:ongoing,completed,planned,suspended',
            'category_id'=>'nullable|exists:categories,id',
            'is_featured'=>'boolean','sort_order'=>'integer',
            'featured_image'=>'nullable|image|max:5120',
            'tags'=>'nullable|array','tags.*'=>'exists:tags,id',
        ]);
        if ($request->hasFile('featured_image')) {
            $data['featured_image_id'] = $this->media->upload($request->file('featured_image'), 'projects')->id;
        }
        $data['is_featured'] = $request->boolean('is_featured');
        $tags = $data['tags'] ?? null;
        unset($data['tags'], $data['featured_image']);
        $project->update($data);
        if ($tags !== null) $project->tags()->sync($tags);
        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }
    public function destroy(Project $project) {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }
}
