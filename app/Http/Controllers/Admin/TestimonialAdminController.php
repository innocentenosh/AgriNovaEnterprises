<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\MediaService;
use Illuminate\Http\Request;

class TestimonialAdminController extends Controller {
    public function __construct(private MediaService $media) {}
    public function index() {
        $testimonials = Testimonial::with('photo')->orderBy('sort_order')->paginate(20);
        return view('admin.testimonials.index', compact('testimonials'));
    }
    public function create() { return view('admin.testimonials.create'); }
    public function store(Request $request) {
        $data = $request->validate([
            'author_name'=>'required|max:255','role'=>'nullable|max:255',
            'organization'=>'nullable|max:255','location'=>'nullable|max:255',
            'quote'=>'required|string','rating'=>'integer|min:1|max:5',
            'is_active'=>'boolean','is_featured'=>'boolean','sort_order'=>'integer',
            'photo'=>'nullable|image|max:3072',
        ]);
        if ($request->hasFile('photo')) {
            $data['photo_id'] = $this->media->upload($request->file('photo'), 'testimonials')->id;
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['photo']);
        Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added.');
    }
    public function edit(Testimonial $testimonial) { return view('admin.testimonials.edit', compact('testimonial')); }
    public function update(Request $request, Testimonial $testimonial) {
        $data = $request->validate([
            'author_name'=>'required|max:255','role'=>'nullable|max:255',
            'organization'=>'nullable|max:255','location'=>'nullable|max:255',
            'quote'=>'required|string','rating'=>'integer|min:1|max:5',
            'is_active'=>'boolean','is_featured'=>'boolean','sort_order'=>'integer',
            'photo'=>'nullable|image|max:3072',
        ]);
        if ($request->hasFile('photo')) {
            $data['photo_id'] = $this->media->upload($request->file('photo'), 'testimonials')->id;
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['photo']);
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }
    public function destroy(Testimonial $testimonial) {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }
    public function reorder(Request $request) {
        foreach ($request->order as $i => $id) Testimonial::where('id', $id)->update(['sort_order' => $i]);
        return response()->json(['ok' => true]);
    }
}
