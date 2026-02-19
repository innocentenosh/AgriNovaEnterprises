@extends('layouts.admin')
@section('title','Settings') @section('page-title','Site Settings')
@section('content')
<div class="py-4 space-y-6">
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($groups as $group)
    <a href="{{ route('admin.settings.group', $group) }}" class="card p-5 text-center hover:border-primary-400 border-2 border-transparent transition-colors">
      <p class="font-semibold text-gray-800 dark:text-white">{{ ucfirst($group) }}</p>
      <p class="text-xs text-gray-400 mt-1">{{ $settings[$group]->count() }} settings</p>
    </a>
    @endforeach
  </div>
  <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
  @csrf
  @foreach($settings as $group => $items)
    <div class="card">
      <div class="card-header"><h3 class="font-semibold text-gray-800 dark:text-white">{{ ucfirst($group) }}</h3></div>
      <div class="card-body space-y-4">
        @foreach($items as $setting)
        <div class="form-group">
          <label class="form-label">{{ $setting->label ?? $setting->key }}</label>
          @if($setting->type === 'textarea')
            <textarea name="{{ $setting->key }}" rows="3" class="form-input">{{ $setting->value }}</textarea>
          @elseif($setting->type === 'boolean')
            <label class="flex items-center space-x-2"><input type="checkbox" name="{{ $setting->key }}" value="1" class="rounded text-primary-600" {{ $setting->value ? 'checked' : '' }}><span class="text-sm text-gray-600 dark:text-gray-400">Enabled</span></label>
          @else
            <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="form-input">
          @endif
          @if($setting->description)<p class="text-xs text-gray-400">{{ $setting->description }}</p>@endif
        </div>
        @endforeach
      </div>
    </div>
  @endforeach
  <button type="submit" class="btn-primary">Save All Settings</button>
  </form>
</div>
@endsection
