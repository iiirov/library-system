@extends('layouts.app')
@section('title', __('messages.loans'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('messages.loans') }}</h1>
    @can('loans.manage')<a href="{{ route('loans.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> {{ __('messages.issue_loan') }}</a>@endcan
</div>
<ul class="nav nav-pills mb-3">
    @foreach (['' => 'all', 'borrowed' => 'borrowed', 'overdue' => 'overdue', 'returned' => 'returned'] as $value => $key)
        <li class="nav-item"><a class="nav-link {{ (string) request('status') === (string) $value ? 'active' : '' }}" href="{{ route('loans.index', $value ? ['status' => $value] : []) }}">{{ __('messages.'.$key) }}</a></li>
    @endforeach
</ul>
<div class="table-responsive">
<table class="table table-striped align-middle">
    <thead><tr>
        @can('loans.view-all')<th scope="col">{{ __('messages.member') }}</th>@endcan
        <th scope="col">{{ __('messages.book') }}</th><th scope="col">{{ __('messages.loaned_at') }}</th><th scope="col">{{ __('messages.due_at') }}</th>
        <th scope="col">{{ __('messages.returned_at') }}</th><th scope="col">{{ __('messages.fine') }}</th><th scope="col">{{ __('messages.status') }}</th>
        @can('loans.manage')<th scope="col">{{ __('messages.actions') }}</th>@endcan
    </tr></thead>
    <tbody>
    @forelse ($loans as $loan)
        <tr>
            @can('loans.view-all')<td>{{ $loan->user->name }}</td>@endcan
            <td>{{ $loan->book->title }}</td>
            <td>{{ $loan->loaned_at->toDateString() }}</td>
            <td>{{ $loan->due_at->toDateString() }}</td>
            <td>{{ $loan->returned_at?->toDateString() ?? '-' }}</td>
            <td>{{ $loan->fine_amount }}</td>
            <td>@include('partials.status', ['loan' => $loan])</td>
            @can('loans.manage')
            <td>
                @if ($loan->status === 'borrowed')
                <form method="POST" action="{{ route('loans.return', $loan) }}">@csrf @method('PATCH')
                    <button class="btn btn-sm btn-success">{{ __('messages.return_book') }}</button></form>
                @endif
            </td>
            @endcan
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $loans->links() }}
@endsection
