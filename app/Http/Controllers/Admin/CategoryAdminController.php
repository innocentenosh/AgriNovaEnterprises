<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryAdminController extends Controller {
    public function index() {
        $categories = Category::with('parent')->orderBy('sort_order')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }
    public function create() {
        $parents = Category::whereNull('parent_id')->orderBy('name')->get();
        return view('admin.categories.create', compact('parents'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'name'=>'required|max:255','slug'=>'nullable|unique:categories,slug',
            'type'=>'in:post,service,project','description'=>'nullable|string',
            'parent_id'=>'nullable|exists:categories,id','sort_order'=>'integer','is_active'=>'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }
    public function edit(Category $category) {
        $parents = Category::whereNull('parent_id')->where('id','!=',$category->id)->orderBy('name')->get();
        return view('admin.categories.edit', compact('category', 'parents'));
    }
    public function update(Request $request, Category $category) {
        $data = $request->validate([
            'name'=>'required|max:255','slug'=>'nullable|unique:categories,slug,'.$category->id,
            'type'=>'in:post,service,project','description'=>'nullable|string',
            'parent_id'=>'nullable|exists:categories,id','sort_order'=>'integer','is_active'=>'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }
    public function destroy(Category $category) {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }
}
