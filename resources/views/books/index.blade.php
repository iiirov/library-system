@extends('layouts.app')
@section('title', __('messages.books'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('messages.books') }}</h1>
    @can('books.manage')<a href="{{ route('books.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> {{ __('messages.add') }}</a>@endcan
</div>

<form class="row g-2 mb-3" method="GET" role="search">
    <div class="col-md-6">
        <label for="q" class="visually-hidden">{{ __('messages.search') }}</label>
        <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('messages.search') }}">
    </div>
    <div class="col-md-4">
        <label for="category" class="visually-hidden">{{ __('messages.category') }}</label>
        <select id="category" name="category" class="form-select">
            <option value="">{{ __('messages.all') }}</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">{{ __('messages.search') }}</button></div>
</form>

<div class="table-responsive">
<table class="table table-striped align-middle">
    <thead><tr>
        <th scope="col">{{ __('messages.title') }}</th><th scope="col">{{ __('messages.author_s') }}</th>
        <th scope="col">{{ __('messages.category') }}</th><th scope="col">{{ __('messages.available') }}</th>
        <th scope="col">{{ __('messages.actions') }}</th>
    </tr></thead>
    <tbody>
    @forelse ($books as $book)
        <tr>
            <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
            <td>{{ $book->authors->pluck('name')->implode(', ') }}</td>
            <td>{{ $book->category->name }}</td>
            <td><span class="badge text-bg-{{ $book->available_copies > 0 ? 'success' : 'secondary' }}">{{ $book->available_copies }} / {{ $book->total_copies }}</span></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('books.show', $book) }}">{{ __('messages.view') }}</a>
                @can('books.manage')<a class="btn btn-sm btn-outline-primary" href="{{ route('books.edit', $book) }}">{{ __('messages.edit') }}</a>@endcan
                @can('books.delete')@include('partials.delete', ['action' => route('books.destroy', $book)])@endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $books->links() }}
@endsection
