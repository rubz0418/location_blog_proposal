@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
    <h1 class="h4 mb-0 section-title">Admin Dashboard</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary" href="{{ route('admin.register') }}">Register Account</a>
        <a class="btn btn-outline-primary" href="{{ route('admin.users') }}">View Registered Users</a>
        <a class="btn btn-outline-primary" href="{{ route('admin.posts') }}">View All Blogs</a>
        <a class="btn btn-primary" href="{{ route('blogs.create') }}">Create Blog</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card card-body"><small class="muted">Users</small><div class="h3 section-title">{{ $usersCount }}</div></div></div>
    <div class="col-md-3"><div class="card card-body"><small class="muted">Blogs</small><div class="h3 section-title">{{ $postsCount }}</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-6"><div class="card card-body"><h6 class="section-title">Users per Month</h6><canvas id="usersPie"></canvas></div></div>
    <div class="col-lg-6"><div class="card card-body"><h6 class="section-title">Blogs per Day</h6><canvas id="postsLine"></canvas></div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('usersPie'), {
    type: 'pie',
    data: {
        labels: @json($usersMonthly->pluck('month')),
        datasets: [{ data: @json($usersMonthly->pluck('count')) }]
    }
});
new Chart(document.getElementById('postsLine'), {
    type: 'line',
    data: {
        labels: @json($postsDaily->pluck('day')),
        datasets: [{ data: @json($postsDaily->pluck('count')), label: 'Blogs created', borderWidth: 2 }]
    }
});
</script>
@endpush

