@extends('layouts.admin')
@section('title','Activity Log') @section('page-title','Activity Log')
@section('content')
<div class="space-y-4 py-4">
  <div class="card overflow-hidden"><table class="data-table">
    <thead><tr><th>User</th><th>Action</th><th>Model</th><th>IP</th><th>Date</th></tr></thead>
    <tbody>
    @forelse($logs as $log)
    <tr>
      <td class="text-sm font-medium text-gray-800 dark:text-white">{{ $log->user?->name ?? 'System' }}</td>
      <td><span class="{{ $log->action === 'deleted' ? 'badge-red' : ($log->action === 'created' ? 'badge-green' : 'badge-blue') }}">{{ $log->action }}</span></td>
      <td class="text-sm text-gray-500 font-mono">{{ $log->model_type ? class_basename($log->model_type).'#'.$log->model_id : '—' }}</td>
      <td class="text-sm text-gray-500 font-mono">{{ $log->ip_address }}</td>
      <td class="text-sm text-gray-500">{{ $log->created_at->format('M d, Y H:i') }}</td>
    </tr>
    @empty<tr><td colspan="5" class="text-center py-10 text-gray-400">No activity yet.</td></tr>@endforelse
    </tbody>
  </table>
  @if($logs->hasPages())<div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $logs->links() }}</div>@endif
  </div>
</div>
@endsection
