<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\Post; use App\Models\Project; use App\Models\Service;
use App\Models\Setting; use App\Models\Testimonial;

class HomeController extends Controller {
    public function index() {
        $featuredServices   = Service::active()->featured()->ordered()->limit(6)->get();
        $featuredProjects   = Project::featured()->limit(3)->get();
        $featuredTestimonials = Testimonial::active()->featured()->ordered()->limit(3)->get();
        $latestPosts        = Post::with(['author','featuredImage'])->published()->latest('published_at')->limit(3)->get();
        return view('public.home.index', compact('featuredServices','featuredProjects','featuredTestimonials','latestPosts'));
    }
}
