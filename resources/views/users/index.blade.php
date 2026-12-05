@extends('layouts.app')
@section('title', __('messages.users'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('messages.users') }}</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> {{ __('messages.add') }}</a>
</div>
<form class="row g-2 mb-3" method="GET" role="search">
    <div class="col-md-7"><label for="q" class="visually-hidden">{{ __('messages.search') }}</label>
        <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('messages.search') }}"></div>
    <div class="col-md-3"><label for="role" class="visually-hidden">{{ __('messages.role') }}</label>
        <select id="role" name="role" class="form-select"><option value="">{{ __('messages.all') }}</option>
            @foreach (\App\Models\User::ROLES as $r)<option value="{{ $r }}" @selected(request('role') === $r)>{{ __('messages.'.$r) }}</option>@endforeach
        </select></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">{{ __('messages.search') }}</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped align-middle">
    <thead><tr><th scope="col">{{ __('messages.name') }}</th><th scope="col">{{ __('messages.email') }}</th><th scope="col">{{ __('messages.role') }}</th><th scope="col">{{ __('messages.membership_number') }}</th><th scope="col">{{ __('messages.actions') }}</th></tr></thead>
    <tbody>
    @foreach ($users as $u)
        <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="badge text-bg-info">{{ __('messages.'.$u->role) }}</span></td><td>{{ $u->membership_number ?: '-' }}</td>
            <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $u) }}">{{ __('messages.edit') }}</a>
                @include('partials.delete', ['action' => route('users.destroy', $u)])</td></tr>
    @endforeach
    </tbody>
</table>
</div>
{{ $users->links() }}
@endsection
