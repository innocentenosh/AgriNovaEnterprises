@extends('layouts.admin')
@section('page-title','Tag')
@section('content')
<form method="POST" action="{{ route('admin.tags.store') }}" class="py-4 max-w-sm">
@csrf
<div class="card p-5 space-y-4">
  <div class="form-group"><label class="form-label">Tag Name *</label><input name="name" type="text" class="form-input" required></div>
  <div class="flex space-x-2"><button type="submit" class="btn-primary">Save</button><a href="{{ route('admin.tags.index') }}" class="btn-secondary">Cancel</a></div>
</div>
</form>
@endsection
