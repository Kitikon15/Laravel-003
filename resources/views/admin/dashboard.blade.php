@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'แดชบอร์ดผู้ดูแลระบบ')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="admin-alert admin-alert-success mb-6">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="admin-alert admin-alert-error mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        </div>
    @endif

    <!-- Dashboard Overview -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">สถิติโดยรวม</h2>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="admin-card p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">ผู้สมัครทั้งหมด</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_applicants'] }}</p>
                    </div>
                </div>
            </div>

            <div class="admin-card p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-user-plus text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">สมัครใหม่ (7 วัน)</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['recent_applicants'] }}</p>
                    </div>
                </div>
            </div>

            <div class="admin-card p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-file-alt text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">โพสต์ทั้งหมด</h3>
                        <p class="text-3xl font-bold text-purple-600">{{ $stats['total_posts'] }}</p>
                    </div>
                </div>
            </div>

            <div class="admin-card p-6 border-l-4 border-yellow-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">อัตราการเติบโต</h3>
                        <p class="text-3xl font-bold text-yellow-600">
                            @if($stats['total_applicants'] > 0)
                                {{ round(($stats['recent_applicants'] / $stats['total_applicants']) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Applicants by Day Chart -->
            <div class="admin-card p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">ผู้สมัครในช่วง 7 วันที่ผ่านมา</h3>
                <div class="chart-container">
                    <canvas id="applicantsChart"></canvas>
                </div>
            </div>

            <!-- Applicants by Month Chart -->
            <div class="admin-card p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">ผู้สมัครในแต่ละเดือน</h3>
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="admin-card">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">กิจกรรมล่าสุด</h3>
            </div>
            <div class="p-6">
                @if($recentApplicants->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentApplicants as $applicant)
                            <div class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <div class="flex-shrink-0">
                                    @if($applicant->profile_image)
                                        <div class="profile-image-container">
                                            <img src="{{ asset('storage/profile_images/' . $applicant->profile_image) }}" alt="{{ $applicant->name }}">
                                        </div>
                                    @else
                                        <div class="profile-image-container">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4 flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $applicant->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $applicant->email }}</p>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $applicant->created_at->diffForHumans() }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-user-clock text-4xl text-gray-300 mb-2"></i>
                        <p class="text-gray-500">ยังไม่มีกิจกรรมล่าสุด</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Hidden data elements for JavaScript -->
<div id="chart-data" style="display: none;">
    <span id="daily-labels" data-value="{{ json_encode($dailyApplicants['labels']) }}"></span>
    <span id="daily-data" data-value="{{ json_encode($dailyApplicants['data']) }}"></span>
    <span id="monthly-labels" data-value="{{ json_encode($monthlyApplicants['labels']) }}"></span>
    <span id="monthly-data" data-value="{{ json_encode($monthlyApplicants['data']) }}"></span>
</div>

<script>
    // Get chart data from hidden elements
    var dailyLabels = JSON.parse(document.getElementById('daily-labels').getAttribute('data-value'));
    var dailyData = JSON.parse(document.getElementById('daily-data').getAttribute('data-value'));
    var monthlyLabels = JSON.parse(document.getElementById('monthly-labels').getAttribute('data-value'));
    var monthlyData = JSON.parse(document.getElementById('monthly-data').getAttribute('data-value'));
    
    // Daily Applicants Chart
    const ctx1 = document.getElementById('applicantsChart').getContext('2d');
    const applicantsChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: dailyLabels,
            datasets: [{
                label: 'จำนวนผู้สมัคร',
                data: dailyData,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Monthly Applicants Chart
    const ctx2 = document.getElementById('monthlyChart').getContext('2d');
    const monthlyChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'จำนวนผู้สมัคร',
                data: monthlyData,
                backgroundColor: 'rgba(16, 185, 129, 0.7)',
                borderColor: 'rgb(16, 185, 129)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
@endsection