<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\Request;

class MediaAdminController extends Controller {
    public function __construct(private MediaService $mediaService) {}
    public function index(Request $request) {
        $media = $this->mediaService->paginate(30, $request->get('type'));
        return view('admin.media.index', compact('media'));
    }
    public function upload(Request $request) {
        $request->validate(['file'=>'required|file|max:10240|mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx']);
        $media = $this->mediaService->upload($request->file('file'), $request->get('folder','general'));
        if ($request->wantsJson()) return response()->json(['media' => $media]);
        return back()->with('success', 'File uploaded.');
    }
    public function update(Request $request, Media $media) {
        $request->validate(['alt_text'=>'nullable|string|max:255','title'=>'nullable|string|max:255','caption'=>'nullable|string']);
        $media->update($request->only(['alt_text','title','caption']));
        return back()->with('success', 'Media updated.');
    }
    public function destroy(Media $media) {
        $this->mediaService->delete($media);
        return back()->with('success', 'File deleted.');
    }
}
