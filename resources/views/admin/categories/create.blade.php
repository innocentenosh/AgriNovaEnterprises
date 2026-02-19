@extends('layouts.admin')
@section('title','Create Category') @section('page-title','Create Category')
@section('content')
<form method="POST" action="{{ route('admin.categories.store') }}" class="py-4 max-w-xl">
@csrf
<div class="card p-5 space-y-4">
  <div class="form-group"><label class="form-label">Name *</label><input name="name" type="text" class="form-input" required value="{{ old('name') }}"></div>
  <div class="form-group"><label class="form-label">Type</label>
    <select name="type" class="form-input"><option value="post">Post</option><option value="service">Service</option><option value="project">Project</option></select>
  </div>
  <div class="form-group"><label class="form-label">Parent Category</label>
    <select name="parent_id" class="form-input"><option value="">— None —</option>@foreach($parents as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select>
  </div>
  <div class="form-group"><label class="form-label">Description</label><textarea name="description" rows="2" class="form-input">{{ old('description') }}</textarea></div>
  <div class="form-group"><label class="form-label">Sort Order</label><input name="sort_order" type="number" class="form-input" value="0"></div>
  <label class="flex items-center space-x-2"><input type="checkbox" name="is_active" value="1" checked class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">Active</span></label>
  <div class="flex space-x-2"><button type="submit" class="btn-primary">Save Category</button><a href="{{ route('admin.categories.index') }}" class="btn-secondary">Cancel</a></div>
</div>
</form>
@endsection
