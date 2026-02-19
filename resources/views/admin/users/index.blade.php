@extends('layouts.admin')
@section('title','Users') @section('page-title','Admin Users')
@section('content')
<div class="space-y-4 py-4">
  <div class="page-header"><a href="{{ route('admin.users.create') }}" class="btn-primary">+ New User</a></div>
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
    @forelse($users as $u)
    <tr>
      <td class="font-medium text-gray-800 dark:text-white flex items-center space-x-3"><img src="{{ $u->avatar_url }}" class="w-7 h-7 rounded-full"><span>{{ $u->name }}</span></td>
      <td class="text-sm text-gray-500">{{ $u->email }}</td>
      <td><span class="badge-blue">{{ $u->role?->name ?? '—' }}</span></td>
      <td><span class="{{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td>
      <td class="text-sm text-gray-500">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
      <td><div class="flex justify-end space-x-2">
        <a href="{{ route('admin.users.edit', $u) }}" class="btn-secondary btn-sm">Edit</a>
        @if($u->id !== auth()->id())
        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete user?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
        @endif
      </div></td>
    </tr>
    @empty<tr><td colspan="6" class="text-center py-10 text-gray-400">No users.</td></tr>@endforelse
    </tbody>
  </table></div>
</div>
@endsection
