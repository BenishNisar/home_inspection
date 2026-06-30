@extends("Layout.layouttwo")
@section("AdminContent")

<style>
    /* Premium Dashboard Styles */
    .dashboard-wrapper { padding: 24px; }

    .welcome-heading { font-size: 24px; font-weight: 700; color: #111827; }

    .metric-card-wrapper {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        transition: all 0.3s ease;
        cursor: pointer;
        height: 100%;
    }
    .metric-card-wrapper:hover { transform: translateY(-5px); border-color: #b10937; }

    .metric-icon-box {
        width: 45px; height: 45px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; margin-bottom: 12px;
    }

    .metric-value { font-size: 26px; font-weight: 800; color: #111827; margin-top: 5px; }

    /* Chart Containers - Fixed for stability */
    .chart-box {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }
    .canvas-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
</style>

<div class="dashboard-wrapper">
    <div class="mb-4">
        <h1 class="welcome-heading">Overview Dashboard</h1>
        <p class="text-muted">Welcome back, {{ auth()->user()->firstname ?? 'Admin' }}. Here is your system activity.</p>
    </div>

    <div class="row g-4 mb-4">
        @php
            $metrics = [
                ['title' => 'Total Users', 'count' => \App\Models\User::count(), 'icon' => 'fa-users', 'color' => '#3b82f6', 'link' => 'users'],
                ['title' => 'Roles', 'count' => \App\Models\Role::count(), 'icon' => 'fa-user-shield', 'color' => '#10b981', 'link' => 'roles'],
                ['title' => 'Blogs', 'count' => \App\Models\Blog::count(), 'icon' => 'fa-blog', 'color' => '#8b5cf6', 'link' => 'blog'],
                ['title' => 'Messages', 'count' => \App\Models\Contact::count(), 'icon' => 'fa-envelope', 'color' => '#ec4899', 'link' => 'contactus']
            ];
        @endphp

        @foreach($metrics as $m)
        <div class="col-md-3 col-sm-6">
            <div class="metric-card-wrapper" onclick="window.location='{{ url($m['link']) }}'">
                <div class="metric-icon-box" style="background: {{ $m['color'] }}20; color: {{ $m['color'] }};">
                    <i class="fa-solid {{ $m['icon'] }}"></i>
                </div>
                <div class="text-muted small text-uppercase fw-bold">{{ $m['title'] }}</div>
                <div class="metric-value">{{ $m['count'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="chart-box">
                <h5 class="mb-4 fw-bold">System Activity Trends</h5>
                <div class="canvas-container">
                    <canvas id="mainTrendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="chart-box">
                <h5 class="mb-4 fw-bold">Distribution</h5>
                <div class="canvas-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const commonOpts = { responsive: true, maintainAspectRatio: false };

    // Trend Chart
    new Chart(document.getElementById('mainTrendChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Activity',
                data: [65, 59, 80, 81, 56, 95],
                borderColor: '#b10937',
                backgroundColor: 'rgba(177, 9, 55, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: commonOpts
    });

    // Pie Chart
    new Chart(document.getElementById('categoryChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Users', 'Blogs', 'Messages'],
            datasets: [{
                data: [{{ \App\Models\User::count() }}, {{ \App\Models\Blog::count() }}, {{ \App\Models\Contact::count() }}],
                backgroundColor: ['#3b82f6', '#8b5cf6', '#ec4899']
            }]
        },
        options: commonOpts
    });
</script>

@endsection
