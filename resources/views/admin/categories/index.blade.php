@extends('layouts.admin')
@section('title','Categories') @section('page-title','Categories')
@section('content')
<div class="space-y-4 py-4">
  <div class="page-header"><p class="text-sm text-gray-500 dark:text-gray-400">Manage content categories.</p><a href="{{ route('admin.categories.create') }}" class="btn-primary">+ New Category</a></div>
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>Name</th><th>Type</th><th>Parent</th><th>Active</th><th>Order</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
    @forelse($categories as $cat)
    <tr>
      <td class="font-medium text-gray-800 dark:text-white">{{ $cat->name }}</td>
      <td><span class="badge-blue">{{ $cat->type }}</span></td>
      <td class="text-sm text-gray-500">{{ $cat->parent?->name ?? '—' }}</td>
      <td><span class="{{ $cat->is_active ? 'badge-green' : 'badge-gray' }}">{{ $cat->is_active ? 'Yes' : 'No' }}</span></td>
      <td class="text-sm text-gray-500">{{ $cat->sort_order }}</td>
      <td><div class="flex justify-end space-x-2">
        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn-secondary btn-sm">Edit</a>
        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
      </div></td>
    </tr>
    @empty<tr><td colspan="6" class="text-center py-10 text-gray-400">No categories yet.</td></tr>@endforelse
    </tbody>
  </table></div>
</div>
@endsection
