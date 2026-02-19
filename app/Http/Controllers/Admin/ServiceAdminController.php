<?php
// ── ServiceAdminController.php ─────────────────────────────
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category; use App\Models\Service;
use App\Services\MediaService;
use Illuminate\Http\Request;

class ServiceAdminController extends Controller {
    public function __construct(private MediaService $media) {}
    public function index() {
        $services = Service::with('featuredImage')->orderBy('sort_order')->paginate(20);
        return view('admin.services.index', compact('services'));
    }
    public function create() {
        $categories = Category::ofType('service')->active()->get();
        return view('admin.services.create', compact('categories'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'title'=>'required|max:255','slug'=>'nullable|unique:services,slug',
            'short_description'=>'nullable|string','description'=>'nullable|string',
            'icon'=>'nullable|string|max:100','category_id'=>'nullable|exists:categories,id',
            'sort_order'=>'integer','is_active'=>'boolean','is_featured'=>'boolean',
            'featured_image'=>'nullable|image|max:5120',
        ]);
        if ($request->hasFile('featured_image')) {
            $data['featured_image_id'] = $this->media->upload($request->file('featured_image'), 'services')->id;
        }
        $data['is_active']   = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['featured_image']);
        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'Service created.');
    }
    public function edit(Service $service) {
        $categories = Category::ofType('service')->active()->get();
        return view('admin.services.edit', compact('service', 'categories'));
    }
    public function update(Request $request, Service $service) {
        $data = $request->validate([
            'title'=>'required|max:255','slug'=>'nullable|unique:services,slug,'.$service->id,
            'short_description'=>'nullable|string','description'=>'nullable|string',
            'icon'=>'nullable|string|max:100','category_id'=>'nullable|exists:categories,id',
            'sort_order'=>'integer','is_active'=>'boolean','is_featured'=>'boolean',
            'featured_image'=>'nullable|image|max:5120',
        ]);
        if ($request->hasFile('featured_image')) {
            $data['featured_image_id'] = $this->media->upload($request->file('featured_image'), 'services')->id;
        }
        $data['is_active']   = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['featured_image']);
        $service->update($data);
        return redirect()->route('admin.services.index')->with('success', 'Service updated.');
    }
    public function destroy(Service $service) {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }
    public function reorder(Request $request) {
        foreach ($request->order as $i => $id) {
            Service::where('id', $id)->update(['sort_order' => $i]);
        }
        return response()->json(['ok' => true]);
    }
}
