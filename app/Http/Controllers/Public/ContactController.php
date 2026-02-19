<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller {
    public function index() { return view('public.contact.index'); }
    public function store(Request $request) {
        $data = $request->validate([
            'name'    => 'required|max:100',
            'email'   => 'required|email',
            'phone'   => 'nullable|max:30',
            'subject' => 'required|max:200',
            'message' => 'required|min:10|max:3000',
        ]);
        ContactMessage::create([
            ...$data,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        return redirect()->route('contact.index')
            ->with('success', 'Thank you! Your message has been received. We will get back to you shortly.');
    }
}
