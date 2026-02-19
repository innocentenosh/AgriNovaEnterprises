@extends('layouts.admin')
@section('title','Media Library') @section('page-title','Media Library')
@section('content')
<div class="space-y-4 py-4">
  <div class="page-header">
    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $media->total() }} files in library.</p>
    <label class="btn-primary cursor-pointer">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
      <span>Upload File</span>
      <form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="hidden" id="uploadForm">
        @csrf<input type="file" name="file" id="fileInput" onchange="document.getElementById('uploadForm').submit()">
      </form>
    </label>
  </div>
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
    @forelse($media as $file)
    <div class="card overflow-hidden group relative">
      @if($file->is_image)
        <img src="{{ $file->url }}" class="w-full h-28 object-cover" alt="{{ $file->alt_text }}">
      @else
        <div class="w-full h-28 bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        </div>
      @endif
      <div class="p-2">
        <p class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate">{{ $file->file_name }}</p>
        <p class="text-xs text-gray-400">{{ $file->human_size }}</p>
      </div>
      <div class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity">
        <form method="POST" action="{{ route('admin.media.destroy', $file) }}" onsubmit="return confirm('Delete file?')">
          @csrf @method('DELETE')
          <button class="bg-red-500 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center hover:bg-red-600">✕</button>
        </form>
      </div>
    </div>
    @empty
    <div class="col-span-full text-center py-16 text-gray-400">
      <p>No files uploaded yet.</p>
    </div>
    @endforelse
  </div>
  @if($media->hasPages())<div class="mt-4">{{ $media->links() }}</div>@endif
</div>
<script>document.querySelector('label.btn-primary').onclick = () => document.getElementById('fileInput').click();</script>
@endsection
