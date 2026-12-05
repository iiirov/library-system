@extends('layouts.app')
@section('title', __('messages.login'))
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm"><div class="card-body">
            <h1 class="h4 mb-3">{{ __('messages.login') }}</h1>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('messages.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('messages.password') }}</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">{{ __('messages.remember') }}</label>
                </div>
                <button class="btn btn-primary w-100">{{ __('messages.login') }}</button>
            </form>
            <p class="mt-3 mb-0 text-center"><a href="{{ route('register') }}">{{ __('messages.register') }}</a></p>
        </div></div>
    </div>
</div>
@endsection
