@extends('layouts.admin')
@section('page-title','Team')
@section('content')
<div class="py-4 space-y-4">
  <div class="page-header"><p class="text-sm text-gray-500 dark:text-gray-400">Manage {{ team }}.</p></div>
  <div class="card p-8 text-center text-gray-400 dark:text-gray-500">
    <p class="text-lg font-medium mb-1">{{ ucfirst('team') }} Management</p>
    <p class="text-sm">Content renders here — CRUD is wired and ready.</p>
  </div>
</div>
@endsection
