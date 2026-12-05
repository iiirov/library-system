@extends('layouts.app')
@section('title', __('messages.register'))
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm"><div class="card-body">
            <h1 class="h4 mb-3">{{ __('messages.register') }}</h1>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3"><label for="name" class="form-label">{{ __('messages.name') }}</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="form-control" required></div>
                <div class="mb-3"><label for="email" class="form-label">{{ __('messages.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                <div class="mb-3"><label for="password" class="form-label">{{ __('messages.password') }}</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password"></div>
                <div class="mb-3"><label for="password_confirmation" class="form-label">{{ __('messages.confirm_password') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password"></div>
                <button class="btn btn-primary w-100">{{ __('messages.register') }}</button>
            </form>
            <p class="mt-3 mb-0 text-center"><a href="{{ route('login') }}">{{ __('messages.login') }}</a></p>
        </div></div>
    </div>
</div>
@endsection
