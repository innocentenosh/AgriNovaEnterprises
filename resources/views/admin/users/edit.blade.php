@extends('layouts.admin')
@section('page-title','User')
@section('content')
<form method="POST" action="{{ route('admin.users.store') }}" class="py-4 max-w-lg">
@csrf
<div class="card p-5 space-y-4">
  <div class="form-group"><label class="form-label">Name *</label><input name="name" type="text" class="form-input" required></div>
  <div class="form-group"><label class="form-label">Email *</label><input name="email" type="email" class="form-input" required></div>
  <div class="form-group"><label class="form-label">Password *</label><input name="password" type="password" class="form-input" required></div>
  <div class="form-group"><label class="form-label">Confirm Password *</label><input name="password_confirmation" type="password" class="form-input" required></div>
  <div class="form-group"><label class="form-label">Role *</label>
    <select name="role_id" class="form-input" required>@foreach( as )<option value="{{ ->id }}">{{ ->name }}</option>@endforeach</select>
  </div>
  <label class="flex items-center space-x-2"><input type="checkbox" name="is_active" value="1" checked class="rounded text-primary-600"><span class="text-sm text-gray-700 dark:text-gray-300">Active</span></label>
  <div class="flex space-x-2"><button type="submit" class="btn-primary">Save User</button><a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a></div>
</div>
</form>
@endsection
