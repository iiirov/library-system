@extends('layouts.app')
@section('title', $book->exists ? __('messages.edit') : __('messages.add'))
@section('content')
<h1 class="h3 mb-3">{{ $book->exists ? __('messages.edit') : __('messages.add') }} - {{ __('messages.books') }}</h1>
@php($selected = old('author_ids', $book->exists ? $book->authors->pluck('id')->all() : []))
<form method="POST" action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}" class="card card-body shadow-sm">
    @csrf
    @if ($book->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-8"><label for="title" class="form-label">{{ __('messages.title') }}</label>
            <input id="title" name="title" value="{{ old('title', $book->title) }}" class="form-control" required></div>
        <div class="col-md-4"><label for="isbn" class="form-label">{{ __('messages.isbn') }}</label>
            <input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-control" required></div>
        <div class="col-md-6"><label for="category_id" class="form-label">{{ __('messages.category') }}</label>
            <select id="category_id" name="category_id" class="form-select" required>
                <option value="">--</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $book->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
            </select></div>
        <div class="col-md-6"><label for="author_ids" class="form-label">{{ __('messages.author_s') }}</label>
            <select id="author_ids" name="author_ids[]" class="form-select" multiple size="5" required>
                @foreach ($authors as $a)<option value="{{ $a->id }}" @selected(in_array($a->id, $selected))>{{ $a->name }}</option>@endforeach
            </select></div>
        <div class="col-md-5"><label for="publisher" class="form-label">{{ __('messages.publisher') }}</label>
            <input id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-control"></div>
        <div class="col-md-3"><label for="published_year" class="form-label">{{ __('messages.year') }}</label>
            <input id="published_year" type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}" class="form-control"></div>
        <div class="col-md-4"><label for="total_copies" class="form-label">{{ __('messages.copies') }}</label>
            <input id="total_copies" type="number" min="1" name="total_copies" value="{{ old('total_copies', $book->total_copies) }}" class="form-control" required></div>
        <div class="col-12"><label for="description" class="form-label">{{ __('messages.description') }}</label>
            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $book->description) }}</textarea></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">{{ __('messages.save') }}</button>
        <a href="{{ route('books.index') }}" class="btn btn-link">{{ __('messages.cancel') }}</a></div>
</form>
@endsection
