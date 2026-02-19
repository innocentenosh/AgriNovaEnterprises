@extends('layouts.admin')
@section('title','SEO Manager') @section('page-title','SEO Manager')
@section('content')
<div class="py-4 space-y-4">
  <p class="text-sm text-gray-500 dark:text-gray-400">Set meta titles, descriptions, and Open Graph data for static pages.</p>
  @foreach($pages as $page)
  @php $meta = $metas[$page] ?? null; @endphp
  <div class="card p-5" x-data="{ open: false }">
    <div class="flex items-center justify-between cursor-pointer" @click="open=!open">
      <h3 class="font-semibold text-gray-800 dark:text-white">{{ ucfirst($page) }} Page</h3>
      <span x-text="open ? '▲' : '▼'" class="text-gray-400 text-xs"></span>
    </div>
    <div x-show="open" class="mt-4">
      <form method="POST" action="{{ route('admin.seo.update') }}" class="space-y-3">
      @csrf
      <input type="hidden" name="page_key" value="{{ $page }}">
      <div class="form-group"><label class="form-label">Meta Title</label><input type="text" name="meta_title" value="{{ $meta?->meta_title }}" class="form-input" placeholder="Page title for search engines"></div>
      <div class="form-group"><label class="form-label">Meta Description</label><textarea name="meta_description" rows="2" class="form-input" placeholder="Page description for search engines">{{ $meta?->meta_description }}</textarea></div>
      <div class="form-group"><label class="form-label">Keywords</label><input type="text" name="meta_keywords" value="{{ $meta?->meta_keywords }}" class="form-input" placeholder="keyword1, keyword2"></div>
      <button type="submit" class="btn-primary btn-sm">Save</button>
      </form>
    </div>
  </div>
  @endforeach
</div>
@endsection
