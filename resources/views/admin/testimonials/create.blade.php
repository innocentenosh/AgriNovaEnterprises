@extends('layouts.admin')
@section('title','Add Testimonial') @section('page-title','Add Testimonial')
@section('content')
<form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="py-4">
@csrf
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 card p-5 space-y-4">
  <div class="form-group"><label class="form-label">Author Name *</label><input name="author_name" type="text" class="form-input" required value="{{ old('author_name') }}"></div>
  <div class="grid grid-cols-2 gap-4">
    <div class="form-group"><label class="form-label">Role / Title</label><input name="role" type="text" class="form-input" value="{{ old('role') }}"></div>
    <div class="form-group"><label class="form-label">Organization</label><input name="organization" type="text" class="form-input" value="{{ old('organization') }}"></div>
    <div class="form-group"><label class="form-label">Location</label><input name="location" type="text" class="form-input" value="{{ old('location') }}"></div>
    <div class="form-group"><label class="form-label">Rating (1-5)</label><input name="rating" type="number" min="1" max="5" class="form-input" value="{{ old('rating',5) }}"></div>
  </div>
  <div class="form-group"><label class="form-label">Quote *</label><textarea name="quote" rows="4" class="form-input" required>{{ old('quote') }}</textarea></div>
</div>
<div class="space-y-5">
  <div class="card p-5 space-y-3">
    <h3 class="font-semibold text-sm text-gray-800 dark:text-white">Settings</h3>
    <label class="flex items-center space-x-2"><input type="checkbox" name="is_active" value="1" checked class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">Active</span></label>
    <label class="flex items-center space-x-2"><input type="checkbox" name="is_featured" value="1" class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">Featured</span></label>
    <div class="form-group"><label class="form-label">Sort Order</label><input name="sort_order" type="number" class="form-input" value="0"></div>
    <div class="form-group"><label class="form-label">Photo</label><input type="file" name="photo" accept="image/*" class="form-input p-1.5 text-xs"></div>
    <div class="flex space-x-2"><button type="submit" class="btn-primary flex-1 justify-center">Save</button><a href="{{ route('admin.testimonials.index') }}" class="btn-secondary">Cancel</a></div>
  </div>
</div>
</div>
</form>
@endsection
