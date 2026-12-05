@extends('layouts.app')
@section('title', __('messages.authors'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('messages.authors') }}</h1>
    <a href="{{ route('authors.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> {{ __('messages.add') }}</a>
</div>
<form class="mb-3" method="GET" role="search">
    <label for="q" class="visually-hidden">{{ __('messages.search') }}</label>
    <div class="input-group"><input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('messages.search') }}"><button class="btn btn-secondary">{{ __('messages.search') }}</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped align-middle">
    <thead><tr><th scope="col">{{ __('messages.name') }}</th><th scope="col">{{ __('messages.nationality') }}</th><th scope="col">{{ __('messages.books') }}</th><th scope="col">{{ __('messages.actions') }}</th></tr></thead>
    <tbody>
    @forelse ($authors as $a)
        <tr><td>{{ $a->name }}</td><td>{{ $a->nationality ?: '-' }}</td><td>{{ $a->books_count }}</td>
            <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('authors.edit', $a) }}">{{ __('messages.edit') }}</a>
                @include('partials.delete', ['action' => route('authors.destroy', $a)])</td></tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $authors->links() }}
@endsection
