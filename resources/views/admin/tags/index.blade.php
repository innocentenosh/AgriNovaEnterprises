@extends('layouts.admin')
@section('title','Tags') @section('page-title','Tags')
@section('content')
<div class="space-y-4 py-4">
  <div class="page-header"><a href="{{ route('admin.tags.create') }}" class="btn-primary">+ New Tag</a></div>
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>Tag Name</th><th>Slug</th><th>Posts</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
    @forelse($tags as $tag)
    <tr>
      <td class="font-medium text-gray-800 dark:text-white">{{ $tag->name }}</td>
      <td class="font-mono text-sm text-gray-500">{{ $tag->slug }}</td>
      <td class="text-sm text-gray-500">{{ $tag->posts_count }}</td>
      <td><div class="flex justify-end space-x-2">
        <a href="{{ route('admin.tags.edit', $tag) }}" class="btn-secondary btn-sm">Edit</a>
        <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
      </div></td>
    </tr>
    @empty<tr><td colspan="4" class="text-center py-10 text-gray-400">No tags yet.</td></tr>@endforelse
    </tbody>
  </table></div>
</div>
@endsection
