@extends('layouts.app')
@section('title', __('messages.categories'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('messages.categories') }}</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> {{ __('messages.add') }}</a>
</div>
<div class="table-responsive">
<table class="table table-striped align-middle">
    <thead><tr><th scope="col">{{ __('messages.name') }}</th><th scope="col">{{ __('messages.description') }}</th><th scope="col">{{ __('messages.books') }}</th><th scope="col">{{ __('messages.actions') }}</th></tr></thead>
    <tbody>
    @forelse ($categories as $c)
        <tr><td>{{ $c->name }}</td><td>{{ $c->description ?: '-' }}</td><td>{{ $c->books_count }}</td>
            <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('categories.edit', $c) }}">{{ __('messages.edit') }}</a>
                @include('partials.delete', ['action' => route('categories.destroy', $c)])</td></tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $categories->links() }}
@endsection
