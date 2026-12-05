@extends('layouts.app')
@section('title', __('messages.issue_loan'))
@section('content')
<h1 class="h3 mb-3">{{ __('messages.issue_loan') }}</h1>
<form method="POST" action="{{ route('loans.store') }}" class="card card-body shadow-sm">
    @csrf
    <div class="mb-3"><label for="user_id" class="form-label">{{ __('messages.member') }}</label>
        <select id="user_id" name="user_id" class="form-select" required>
            <option value="">--</option>
            @foreach ($members as $m)<option value="{{ $m->id }}" @selected(old('user_id') == $m->id)>{{ $m->name }} ({{ $m->membership_number }})</option>@endforeach
        </select></div>
    <div class="mb-3"><label for="book_id" class="form-label">{{ __('messages.book') }}</label>
        <select id="book_id" name="book_id" class="form-select" required>
            <option value="">--</option>
            @foreach ($books as $b)<option value="{{ $b->id }}" @selected(old('book_id') == $b->id)>{{ $b->title }} ({{ $b->available_copies }})</option>@endforeach
        </select></div>
    <div class="mb-3"><label for="days" class="form-label">{{ __('messages.loan_days') }}</label>
        <input id="days" type="number" name="days" min="1" max="60" value="{{ old('days', 14) }}" class="form-control" required></div>
    <div><button class="btn btn-primary">{{ __('messages.save') }}</button> <a href="{{ route('loans.index') }}" class="btn btn-link">{{ __('messages.cancel') }}</a></div>
</form>
@endsection
