{{-- resources/views/admin/services/index.blade.php --}}
@extends('layouts.admin')
@section('title','Services') @section('page-title','Services') @section('breadcrumb','Content / Services')
@section('content')
<div class="space-y-4 py-4">
    <div class="page-header">
        <p class="text-sm text-gray-500 dark:text-gray-400">Manage AgriNova products and services.</p>
        <a href="{{ route('admin.services.create') }}" class="btn-primary"><span>+ New Service</span></a>
    </div>
    <div class="card overflow-hidden">
        <table class="data-table">
            <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Featured</th><th>Order</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
            @forelse($services as $service)
            <tr>
                <td class="font-medium text-gray-800 dark:text-white">{{ $service->title }}</td>
                <td class="text-sm text-gray-500">{{ $service->category?->name ?? '—' }}</td>
                <td><span class="{{ $service->is_active ? 'badge-green' : 'badge-gray' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td><span class="{{ $service->is_featured ? 'badge-gold' : 'badge-gray' }}">{{ $service->is_featured ? 'Yes' : 'No' }}</span></td>
                <td class="text-sm text-gray-500">{{ $service->sort_order }}</td>
                <td><div class="flex justify-end space-x-2">
                    <a href="{{ route('admin.services.edit', $service) }}" class="btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Delete</button></form>
                </div></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-10 text-gray-400">No services yet. <a href="{{ route('admin.services.create') }}" class="text-primary-600">Create one →</a></td></tr>
            @endforelse
            </tbody>
        </table>
        @if($services->hasPages())<div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $services->links() }}</div>@endif
    </div>
</div>
@endsection
