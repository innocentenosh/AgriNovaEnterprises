@extends('layouts.admin')
@section('title','Messages') @section('page-title','Contact Messages')
@section('content')
<div class="space-y-4 py-4">
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
    @forelse($messages as $m)
    <tr class="{{ $m->status === 'unread' ? 'font-semibold' : '' }}">
      <td class="text-gray-800 dark:text-white">{{ $m->name }}</td>
      <td class="text-sm text-gray-500">{{ $m->email }}</td>
      <td class="text-sm max-w-xs truncate">{{ $m->subject }}</td>
      <td><span class="{{ $m->status==='unread' ? 'badge-red' : ($m->status==='replied' ? 'badge-green' : 'badge-gray') }}">{{ ucfirst($m->status) }}</span></td>
      <td class="text-sm text-gray-500">{{ $m->created_at->format('M d, Y') }}</td>
      <td><div class="flex justify-end space-x-2">
        <a href="{{ route('admin.messages.show', $m) }}" class="btn-secondary btn-sm">View</a>
        <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
      </div></td>
    </tr>
    @empty<tr><td colspan="6" class="text-center py-10 text-gray-400">No messages yet.</td></tr>@endforelse
    </tbody>
  </table>
  @if($messages->hasPages())<div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $messages->links() }}</div>@endif
  </div>
</div>
@endsection
