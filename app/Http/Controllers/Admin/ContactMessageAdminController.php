<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageAdminController extends Controller {
    public function index(Request $request) {
        $messages = ContactMessage::when($request->status, fn($q,$s)=>$q->where('status',$s))
            ->latest()->paginate(20);
        return view('admin.messages.index', compact('messages'));
    }
    public function show(ContactMessage $message) {
        if ($message->status === 'unread') $message->markAsRead();
        return view('admin.messages.show', compact('message'));
    }
    public function markRead(ContactMessage $message) {
        $message->markAsRead();
        return back()->with('success', 'Marked as read.');
    }
    public function markSpam(ContactMessage $message) {
        $message->update(['status'=>'spam']);
        return back()->with('success', 'Marked as spam.');
    }
    public function destroy(ContactMessage $message) {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
