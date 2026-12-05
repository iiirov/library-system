@extends('layouts.app')
@section('title', $user->exists ? __('messages.edit') : __('messages.add'))
@section('content')
<h1 class="h3 mb-3">{{ $user->exists ? __('messages.edit') : __('messages.add') }} - {{ __('messages.users') }}</h1>
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card card-body shadow-sm">
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label for="name" class="form-label">{{ __('messages.name') }}</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
        <div class="col-md-6"><label for="email" class="form-label">{{ __('messages.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required></div>
        <div class="col-md-4"><label for="role" class="form-label">{{ __('messages.role') }}</label>
            <select id="role" name="role" class="form-select" required>
                @foreach (\App\Models\User::ROLES as $r)<option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ __('messages.'.$r) }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label for="phone" class="form-label">{{ __('messages.phone') }}</label>
            <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
        <div class="col-md-4"><label for="membership_number" class="form-label">{{ __('messages.membership_number') }}</label>
            <input id="membership_number" name="membership_number" value="{{ old('membership_number', $user->membership_number) }}" class="form-control"></div>
        <div class="col-md-6"><label for="password" class="form-label">{{ __('messages.password') }}</label>
            <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" @required(! $user->exists)></div>
        <div class="col-md-6"><label for="password_confirmation" class="form-label">{{ __('messages.confirm_password') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">{{ __('messages.save') }}</button> <a href="{{ route('users.index') }}" class="btn btn-link">{{ __('messages.cancel') }}</a></div>
</form>
@endsection
