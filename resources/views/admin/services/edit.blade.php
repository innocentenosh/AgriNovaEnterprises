@extends('layouts.admin')
@section('title','Create Service') @section('page-title','Create Service')
@section('content')
<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="space-y-6 py-4">
@csrf
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 space-y-5">
  <div class="card p-5 space-y-4">
    <div class="form-group"><label class="form-label">Title *</label><input name="title" type="text" class="form-input" required value="{{ old('title') }}"></div>
    <div class="form-group"><label class="form-label">Short Description</label><textarea name="short_description" rows="2" class="form-input">{{ old('short_description') }}</textarea></div>
    <div class="form-group"><label class="form-label">Full Description</label><textarea name="description" rows="10" class="form-input">{{ old('description') }}</textarea></div>
    <div class="form-group"><label class="form-label">Icon Class</label><input name="icon" type="text" class="form-input font-mono text-sm" placeholder="e.g. heroicon-o-beaker" value="{{ old('icon') }}"></div>
  </div>
</div>
<div class="space-y-5">
  <div class="card p-5 space-y-3">
    <h3 class="font-semibold text-sm text-gray-800 dark:text-white">Settings</h3>
    <div class="form-group"><label class="form-label">Category</label>
      <select name="category_id" class="form-input"><option value="">— None —</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select>
    </div>
    <div class="form-group"><label class="form-label">Sort Order</label><input name="sort_order" type="number" class="form-input" value="{{ old('sort_order',0) }}"></div>
    <label class="flex items-center space-x-2"><input type="checkbox" name="is_active" value="1" checked class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">Active</span></label>
    <label class="flex items-center space-x-2"><input type="checkbox" name="is_featured" value="1" class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">Featured</span></label>
    <div class="form-group"><label class="form-label">Image</label><input type="file" name="featured_image" accept="image/*" class="form-input p-1.5 text-xs"></div>
    <div class="flex space-x-2"><button type="submit" class="btn-primary flex-1 justify-center">Save</button><a href="{{ route('admin.services.index') }}" class="btn-secondary">Cancel</a></div>
  </div>
</div>
</div>
</form>
@endsection
