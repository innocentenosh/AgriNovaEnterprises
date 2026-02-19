@extends('layouts.admin')
@section('title','Testimonials') @section('page-title','Testimonials')
@section('content')
<div class="space-y-4 py-4">
  <div class="page-header"><p class="text-sm text-gray-500 dark:text-gray-400">Manage farmer and partner testimonials.</p><a href="{{ route('admin.testimonials.create') }}" class="btn-primary">+ Add Testimonial</a></div>
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>Author</th><th>Role / Org</th><th>Rating</th><th>Status</th><th>Featured</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
    @forelse($testimonials as $t)
    <tr>
      <td class="font-medium text-gray-800 dark:text-white">{{ $t->author_name }}</td>
      <td class="text-sm text-gray-500">{{ $t->role }}{{ $t->organization ? ' · '.$t->organization : '' }}</td>
      <td class="text-yellow-500">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5-$t->rating) }}</td>
      <td><span class="{{ $t->is_active ? 'badge-green' : 'badge-gray' }}">{{ $t->is_active ? 'Active' : 'Hidden' }}</span></td>
      <td>{{ $t->is_featured ? '⭐' : '—' }}</td>
      <td><div class="flex justify-end space-x-2">
        <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn-secondary btn-sm">Edit</a>
        <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
      </div></td>
    </tr>
    @empty<tr><td colspan="6" class="text-center py-10 text-gray-400">No testimonials yet.</td></tr>@endforelse
    </tbody>
  </table></div>
</div>
@endsection
