<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\Project;
class ProjectController extends Controller {
    public function index() { $projects = Project::with('featuredImage')->latest()->paginate(9); return view('public.projects.index', compact('projects')); }
    public function show(Project $project) { $project->load(['featuredImage','tags','seoMeta']); return view('public.projects.show', compact('project')); }
}
