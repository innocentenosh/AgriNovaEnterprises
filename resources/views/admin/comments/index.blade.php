@extends('layouts.admin')
@section('title','Comments') @section('page-title','Comment Moderation')
@section('content')
<div class="space-y-4 py-4">
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>Author</th><th>Comment</th><th>Post</th><th>Status</th><th>Date</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
    @forelse($comments as $c)
    <tr>
      <td><p class="font-medium text-sm text-gray-800 dark:text-white">{{ $c->author_name }}</p><p class="text-xs text-gray-400">{{ $c->author_email }}</p></td>
      <td class="text-sm text-gray-600 dark:text-gray-400 max-w-xs truncate">{{ $c->body }}</td>
      <td class="text-sm text-gray-500 max-w-xs truncate">{{ $c->post?->title }}</td>
      <td><span class="{{ $c->status==='approved' ? 'badge-green' : ($c->status==='pending' ? 'badge-gold' : 'badge-red') }}">{{ ucfirst($c->status) }}</span></td>
      <td class="text-sm text-gray-500">{{ $c->created_at->format('M d') }}</td>
      <td><div class="flex justify-end space-x-2">
        @if($c->status !== 'approved')<form method="POST" action="{{ route('admin.comments.approve', $c) }}">@csrf @method('PATCH')<button class="btn-primary btn-sm">Approve</button></form>@endif
        <form method="POST" action="{{ route('admin.comments.destroy', $c) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
      </div></td>
    </tr>
    @empty<tr><td colspan="6" class="text-center py-10 text-gray-400">No comments yet.</td></tr>@endforelse
    </tbody>
  </table></div>
</div>
@endsection
