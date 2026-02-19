@extends('layouts.admin')
@section('title','View Message') @section('page-title','Message Detail')
@section('content')
<div class="py-4 max-w-2xl space-y-4">
  <div class="card p-6 space-y-4">
    <div class="flex items-start justify-between">
      <div><h2 class="text-lg font-semibold text-gray-800 dark:text-white">{{ $message->subject }}</h2><p class="text-sm text-gray-500">From {{ $message->name }} &lt;{{ $message->email }}&gt; • {{ $message->created_at->format('M d, Y H:i') }}</p></div>
      <span class="{{ $message->status==='unread' ? 'badge-red' : ($message->status==='replied' ? 'badge-green' : 'badge-gray') }}">{{ ucfirst($message->status) }}</span>
    </div>
    <div class="prose dark:prose-invert max-w-none"><p class="whitespace-pre-wrap text-gray-700 dark:text-gray-300">{{ $message->message }}</p></div>
    @if($message->phone)<p class="text-sm text-gray-500">📞 {{ $message->phone }}</p>@endif
    <div class="flex space-x-2 pt-2">
      <a href="mailto:{{ $message->email }}" class="btn-primary">Reply via Email</a>
      <form method="POST" action="{{ route('admin.messages.spam', $message) }}">@csrf @method('PATCH')<button class="btn-secondary">Mark Spam</button></form>
      <a href="{{ route('admin.messages.index') }}" class="btn-secondary">← Back</a>
    </div>
  </div>
</div>
@endsection
