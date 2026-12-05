@extends('layouts.app')
@section('title', $book->title)
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h1 class="h3">{{ $book->title }}</h1>
    <dl class="row mb-0">
        <dt class="col-sm-3">{{ __('messages.author_s') }}</dt><dd class="col-sm-9">{{ $book->authors->pluck('name')->implode(', ') }}</dd>
        <dt class="col-sm-3">{{ __('messages.isbn') }}</dt><dd class="col-sm-9">{{ $book->isbn }}</dd>
        <dt class="col-sm-3">{{ __('messages.category') }}</dt><dd class="col-sm-9">{{ $book->category->name }}</dd>
        <dt class="col-sm-3">{{ __('messages.publisher') }}</dt><dd class="col-sm-9">{{ $book->publisher ?: '-' }}</dd>
        <dt class="col-sm-3">{{ __('messages.year') }}</dt><dd class="col-sm-9">{{ $book->published_year ?: '-' }}</dd>
        <dt class="col-sm-3">{{ __('messages.available') }}</dt><dd class="col-sm-9">{{ $book->available_copies }} / {{ $book->total_copies }}</dd>
        <dt class="col-sm-3">{{ __('messages.description') }}</dt><dd class="col-sm-9">{{ $book->description ?: '-' }}</dd>
    </dl>
</div></div>
<a href="{{ route('books.index') }}" class="btn btn-link mt-3">{{ __('messages.back') }}</a>
@endsection
