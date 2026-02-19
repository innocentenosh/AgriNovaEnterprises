<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentAdminController extends Controller {
    public function index(Request $request) {
        $comments = Comment::with('post')
            ->when($request->status, fn($q,$s)=>$q->where('status',$s))
            ->latest()->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }
    public function approve(Comment $comment) {
        $comment->approve();
        return back()->with('success', 'Comment approved.');
    }
    public function spam(Comment $comment) {
        $comment->markSpam();
        return back()->with('success', 'Marked as spam.');
    }
    public function destroy(Comment $comment) {
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}
