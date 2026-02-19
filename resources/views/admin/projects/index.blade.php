@extends('layouts.admin')
@section('title','Projects') @section('page-title','Projects') @section('breadcrumb','Content / Projects')
@section('content')
<div class="space-y-4 py-4">
  <div class="page-header">
    <p class="text-sm text-gray-500 dark:text-gray-400">Manage impact projects and portfolio.</p>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary">+ New Project</a>
  </div>
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>Title</th><th>Location</th><th>Status</th><th>Featured</th><th>Date</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
    @forelse($projects as $project)
    <tr>
      <td class="font-medium text-gray-800 dark:text-white">{{ $project->title }}</td>
      <td class="text-sm text-gray-500">{{ $project->location ?? '—' }}</td>
      <td><span class="{{ $project->status === 'ongoing' ? 'badge-green' : ($project->status === 'completed' ? 'badge-blue' : 'badge-gray') }}">{{ ucfirst($project->status) }}</span></td>
      <td>{{ $project->is_featured ? '⭐' : '—' }}</td>
      <td class="text-sm text-gray-500">{{ $project->start_date?->format('M Y') ?? '—' }}</td>
      <td><div class="flex justify-end space-x-2">
        <a href="{{ route('admin.projects.edit', $project) }}" class="btn-secondary btn-sm">Edit</a>
        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="6" class="text-center py-10 text-gray-400">No projects yet. <a href="{{ route('admin.projects.create') }}" class="text-primary-600">Create one →</a></td></tr>
    @endforelse
    </tbody>
  </table>
  @if($projects->hasPages())<div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $projects->links() }}</div>@endif
  </div>
</div>
@endsection
