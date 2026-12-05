@extends('layouts.app')
@section('title', __('messages.dashboard'))
@section('content')
<h1 class="h3 mb-4">{{ __('messages.welcome', ['name' => auth()->user()->name]) }}</h1>

<div class="row g-3 mb-4">
    @foreach ($cards as $key => $value)
        <div class="col-6 col-lg-{{ $isStaff ? 2 : 3 }}">
            <div class="card stat-card shadow-sm h-100 text-center"><div class="card-body">
                <div class="display-6">{{ $value }}</div>
                <div class="text-muted">{{ __('messages.'.$key) }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    @if ($isStaff)
    <div class="col-lg-6"><div class="card shadow-sm h-100"><div class="card-body">
        <h2 class="h6">{{ __('messages.loans_per_month') }}</h2>
        <canvas id="chartMonths" role="img" aria-label="{{ __('messages.loans_per_month') }}"></canvas>
    </div></div></div>
    <div class="col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
        <h2 class="h6">{{ __('messages.books_per_category') }}</h2>
        <canvas id="chartCategories" role="img" aria-label="{{ __('messages.books_per_category') }}"></canvas>
    </div></div></div>
    @endif
    <div class="col-lg-{{ $isStaff ? 3 : 6 }}"><div class="card shadow-sm h-100"><div class="card-body">
        <h2 class="h6">{{ __('messages.loan_status') }}</h2>
        <canvas id="chartStatus" role="img" aria-label="{{ __('messages.loan_status') }}"></canvas>
    </div></div></div>
</div>

<div class="card shadow-sm mb-4"><div class="card-body">
    <h2 class="h6">{{ __('messages.recent_loans') }}</h2>
    <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
        <thead><tr>
            @if ($isStaff)<th scope="col">{{ __('messages.member') }}</th>@endif
            <th scope="col">{{ __('messages.book') }}</th><th scope="col">{{ __('messages.due_at') }}</th><th scope="col">{{ __('messages.status') }}</th>
        </tr></thead>
        <tbody>
        @forelse ($recentLoans as $loan)
            <tr>
                @if ($isStaff)<td>{{ $loan->user->name }}</td>@endif
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->due_at->toDateString() }}</td>
                <td>@include('partials.status', ['loan' => $loan])</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div></div>

<div class="card shadow-sm"><div class="card-body">
    <h2 class="h6">{{ __('messages.telegram_link') }}</h2>
    <form method="POST" action="{{ route('profile.telegram-code') }}">@csrf
        <button class="btn btn-outline-primary btn-sm"><i class="bi bi-telegram" aria-hidden="true"></i> {{ __('messages.generate_code') }}</button>
    </form>
</div></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const status = @json($loanStatus);
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: [@json(__('messages.borrowed')), @json(__('messages.overdue')), @json(__('messages.returned'))],
            datasets: [{ data: [status.borrowed, status.overdue, status.returned], backgroundColor: ['#0d6efd', '#dc3545', '#198754'] }]
        }
    });
    @if ($isStaff)
    const months = @json($loansPerMonth);
    new Chart(document.getElementById('chartMonths'), {
        type: 'bar',
        data: { labels: months.labels, datasets: [{ label: @json(__('messages.loans')), data: months.data, backgroundColor: '#0d6efd' }] },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    const cats = @json($booksPerCategory);
    new Chart(document.getElementById('chartCategories'), {
        type: 'pie',
        data: { labels: cats.labels, datasets: [{ data: cats.data }] }
    });
    @endif
</script>
@endpush
