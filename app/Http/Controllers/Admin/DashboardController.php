<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'posts'          => Post::count(),
            'published'      => Post::where('status', 'published')->count(),
            'services'       => Service::count(),
            'projects'       => Project::count(),
            'team'           => TeamMember::count(),
            'testimonials'   => Testimonial::count(),
            'unread_messages'=> ContactMessage::unread()->count(),
            'pending_comments'=> Comment::pending()->count(),
            'users'          => User::count(),
        ];

        $recentPosts = Post::with(['author', 'category'])
            ->latest()
            ->limit(5)
            ->get();

        $recentMessages = ContactMessage::latest()
            ->limit(5)
            ->get();

        $recentActivity = ActivityLog::with('user')
            ->latest()
            ->limit(10)
            ->get();

        $pendingComments = Comment::with('post')
            ->pending()
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats', 'recentPosts', 'recentMessages',
            'recentActivity', 'pendingComments'
        ));
    }
}
