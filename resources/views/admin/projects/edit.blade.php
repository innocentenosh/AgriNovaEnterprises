@extends('layouts.admin')
@section('title','Create Project') @section('page-title','Create Project')
@section('content')
<form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="space-y-6 py-4">
@csrf
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 space-y-5">
  <div class="card p-5 space-y-4">
    <div class="form-group"><label class="form-label">Title *</label><input name="title" type="text" class="form-input" required value="{{ old('title') }}"></div>
    <div class="form-group"><label class="form-label">Short Description</label><textarea name="short_description" rows="2" class="form-input">{{ old('short_description') }}</textarea></div>
    <div class="form-group"><label class="form-label">Full Description</label><textarea name="description" rows="10" class="form-input">{{ old('description') }}</textarea></div>
    <div class="grid grid-cols-2 gap-4">
      <div class="form-group"><label class="form-label">Client</label><input name="client" type="text" class="form-input" value="{{ old('client') }}"></div>
      <div class="form-group"><label class="form-label">Location</label><input name="location" type="text" class="form-input" value="{{ old('location') }}"></div>
      <div class="form-group"><label class="form-label">Funder</label><input name="funder" type="text" class="form-input" value="{{ old('funder') }}"></div>
      <div class="form-group"><label class="form-label">Status</label>
        <select name="status" class="form-input">
          <option value="ongoing">Ongoing</option><option value="completed">Completed</option>
          <option value="planned">Planned</option><option value="suspended">Suspended</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Start Date</label><input name="start_date" type="date" class="form-input" value="{{ old('start_date') }}"></div>
      <div class="form-group"><label class="form-label">End Date</label><input name="end_date" type="date" class="form-input" value="{{ old('end_date') }}"></div>
    </div>
  </div>
</div>
<div class="space-y-5">
  <div class="card p-5 space-y-3">
    <h3 class="font-semibold text-sm text-gray-800 dark:text-white">Settings</h3>
    <div class="form-group"><label class="form-label">Category</label>
      <select name="category_id" class="form-input"><option value="">— None —</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
    </div>
    <label class="flex items-center space-x-2"><input type="checkbox" name="is_featured" value="1" class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">Featured</span></label>
    <div class="form-group"><label class="form-label">Tags</label>
      <div class="space-y-1 max-h-40 overflow-y-auto">@foreach($tags as $tag)<label class="flex items-center space-x-2"><input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">{{ $tag->name }}</span></label>@endforeach</div>
    </div>
    <div class="form-group"><label class="form-label">Image</label><input type="file" name="featured_image" accept="image/*" class="form-input p-1.5 text-xs"></div>
    <div class="flex space-x-2"><button type="submit" class="btn-primary flex-1 justify-center">Save</button><a href="{{ route('admin.projects.index') }}" class="btn-secondary">Cancel</a></div>
  </div>
</div>
</div>
</form>
@endsection
