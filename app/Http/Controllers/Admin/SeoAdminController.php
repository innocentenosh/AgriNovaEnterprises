<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use Illuminate\Http\Request;

class SeoAdminController extends Controller {
    public function index() {
        $pages = ['home','about','contact','blog','services','projects','testimonials'];
        $metas = SeoMeta::whereIn('page_key', $pages)->get()->keyBy('page_key');
        return view('admin.seo.index', compact('pages', 'metas'));
    }
    public function update(Request $request) {
        $request->validate(['page_key'=>'required|string']);
        SeoMeta::updateOrCreate(
            ['page_key' => $request->page_key],
            $request->only(['meta_title','meta_description','meta_keywords','og_title','og_description','robots','canonical_url'])
        );
        return back()->with('success', 'SEO meta saved.');
    }
}
