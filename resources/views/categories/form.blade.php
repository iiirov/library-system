@extends('layouts.app')
@section('title', $category->exists ? __('messages.edit') : __('messages.add'))
@section('content')
<h1 class="h3 mb-3">{{ $category->exists ? __('messages.edit') : __('messages.add') }} - {{ __('messages.categories') }}</h1>
<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="card card-body shadow-sm">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <div class="mb-3"><label for="name" class="form-label">{{ __('messages.name') }}</label>
        <input id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control" required></div>
    <div class="mb-3"><label for="description" class="form-label">{{ __('messages.description') }}</label>
        <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea></div>
    <div><button class="btn btn-primary">{{ __('messages.save') }}</button> <a href="{{ route('categories.index') }}" class="btn btn-link">{{ __('messages.cancel') }}</a></div>
</form>
@endsection
