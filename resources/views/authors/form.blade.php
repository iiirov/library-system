@extends('layouts.app')
@section('title', $author->exists ? __('messages.edit') : __('messages.add'))
@section('content')
<h1 class="h3 mb-3">{{ $author->exists ? __('messages.edit') : __('messages.add') }} - {{ __('messages.authors') }}</h1>
<form method="POST" action="{{ $author->exists ? route('authors.update', $author) : route('authors.store') }}" class="card card-body shadow-sm">
    @csrf
    @if ($author->exists) @method('PUT') @endif
    <div class="mb-3"><label for="name" class="form-label">{{ __('messages.name') }}</label>
        <input id="name" name="name" value="{{ old('name', $author->name) }}" class="form-control" required></div>
    <div class="mb-3"><label for="nationality" class="form-label">{{ __('messages.nationality') }}</label>
        <input id="nationality" name="nationality" value="{{ old('nationality', $author->nationality) }}" class="form-control"></div>
    <div class="mb-3"><label for="biography" class="form-label">{{ __('messages.biography') }}</label>
        <textarea id="biography" name="biography" rows="4" class="form-control">{{ old('biography', $author->biography) }}</textarea></div>
    <div><button class="btn btn-primary">{{ __('messages.save') }}</button> <a href="{{ route('authors.index') }}" class="btn btn-link">{{ __('messages.cancel') }}</a></div>
</form>
@endsection
