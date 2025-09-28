@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="stat-card card text-center" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="d-flex justify-content-center mb-3">
                    <div class="rounded-circle bg-opacity-10 p-3" style="background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-newspaper fa-2x" style="color: #0d6efd;"></i>
                    </div>
                </div>
                <h3 class="card-title">{{ $stats['news_count'] }}</h3>
                <p class="card-text">ข่าวสาร</p>
                <a href="{{ route('admin.news.index') }}" class="btn btn-sm" style="background-color: #f8f9fa; color: #0d6efd; border: 1px solid #dee2e6;">จัดการ</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card card text-center" style="border-left-color: #6c757d;">
            <div class="card-body">
                <div class="d-flex justify-content-center mb-3">
                    <div class="rounded-circle bg-opacity-10 p-3" style="background-color: rgba(108, 117, 125, 0.1);">
                        <i class="fas fa-video fa-2x" style="color: #6c757d;"></i>
                    </div>
                </div>
                <h3 class="card-title">{{ $stats['videos_count'] }}</h3>
                <p class="card-text">วิดีโอ</p>
                <a href="{{ route('admin.videos.index') }}" class="btn btn-sm" style="background-color: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6;">จัดการ</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card card text-center" style="border-left-color: #28a745;">
            <div class="card-body">
                <div class="d-flex justify-content-center mb-3">
                    <div class="rounded-circle bg-opacity-10 p-3" style="background-color: rgba(40, 167, 69, 0.1);">
                        <i class="fas fa-trophy fa-2x" style="color: #28a745;"></i>
                    </div>
                </div>
                <h3 class="card-title">{{ $stats['achievements_count'] }}</h3>
                <p class="card-text">ผลงานนักศึกษา</p>
                <a href="{{ route('admin.achievements.index') }}" class="btn btn-sm" style="background-color: #f8f9fa; color: #28a745; border: 1px solid #dee2e6;">จัดการ</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card card text-center" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="d-flex justify-content-center mb-3">
                    <div class="rounded-circle bg-opacity-10 p-3" style="background-color: rgba(13, 110, 253, 0.1);">
                        <i class="fas fa-users fa-2x" style="color: #0d6efd;"></i>
                    </div>
                </div>
                <h3 class="card-title">{{ $stats['faculty_count'] }}</h3>
                <p class="card-text">อาจารย์</p>
                <a href="{{ route('admin.faculty.index') }}" class="btn btn-sm" style="background-color: #f8f9fa; color: #0d6efd; border: 1px solid #dee2e6;">จัดการ</a>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <div class="col-md-8">
        <div class="card-custom card">
            <div class="card-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2" style="color: #0d6efd;"></i> สถิติการเข้าชม</h5>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 300px;">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <div class="text-center">
                            <i class="fas fa-chart-line fa-3x" style="color: #6c757d;"></i>
                            <p class="text-muted mb-0">กราฟสถิติจะแสดงที่นี่</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card-custom card">
            <div class="card-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                <h5 class="mb-0"><i class="fas fa-bell me-2" style="color: #0d6efd;"></i> การแจ้งเตือน</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item" style="border-bottom: 1px solid #dee2e6;">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle" style="color: #0d6efd;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">ระบบอัปเดต</h6>
                                <p class="mb-1 text-muted small">ระบบได้รับการอัปเดตเวอร์ชันใหม่แล้ว</p>
                                <small class="text-muted">2 ชั่วโมงที่แล้ว</small>
                            </div>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">แจ้งเตือนการใช้งาน</h6>
                                <p class="mb-1 text-muted small">มีการเข้าระบบผิดพลาด 3 ครั้ง</p>
                                <small class="text-muted">5 ชั่วโมงที่แล้ว</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-md-6">
        <div class="card-custom card">
            <div class="card-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                <h5 class="mb-0"><i class="fas fa-newspaper me-2" style="color: #0d6efd;"></i> ข่าวสารล่าสุด</h5>
            </div>
            <div class="card-body">
                @forelse($stats['recent_news'] as $news)
                    <div class="d-flex border-bottom pb-3 mb-3" style="border-color: #dee2e6 !important;">
                        <div class="flex-shrink-0">
                            <div class="rounded p-2" style="background-color: rgba(13, 110, 253, 0.1);">
                                <i class="fas fa-newspaper" style="color: #0d6efd;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ Str::limit($news->title_th, 50) }}</h6>
                            <p class="mb-1 text-muted small">{{ Str::limit($news->content_th, 80) }}</p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $news->publish_date->format('d/m/Y') }}</small>
                                @if($news->is_published)
                                    <span class="badge" style="background-color: #0d6efd;">เผยแพร่</span>
                                @else
                                    <span class="badge" style="background-color: #6c757d;">ร่าง</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-newspaper fa-2x" style="color: #6c757d;"></i>
                        <p class="text-muted mb-0">ยังไม่มีข่าวสาร</p>
                    </div>
                @endforelse
                <div class="text-center mt-3">
                    <a href="{{ route('admin.news.index') }}" class="btn btn-sm" style="background-color: #f8f9fa; color: #0d6efd; border: 1px solid #dee2e6;">ดูทั้งหมด</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-custom card">
            <div class="card-header" style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                <h5 class="mb-0"><i class="fas fa-video me-2" style="color: #0d6efd;"></i> วิดีโอล่าสุด</h5>
            </div>
            <div class="card-body">
                @forelse($stats['recent_videos'] as $video)
                    <div class="d-flex border-bottom pb-3 mb-3" style="border-color: #dee2e6 !important;">
                        <div class="flex-shrink-0">
                            <div class="rounded p-2" style="background-color: rgba(108, 117, 125, 0.1);">
                                <i class="fas fa-video" style="color: #6c757d;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ Str::limit($video->title_th, 50) }}</h6>
                            <p class="mb-1 text-muted small">{{ Str::limit($video->description_th, 80) }}</p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $video->publish_date->format('d/m/Y') }} | {{ number_format($video->view_count) }} views</small>
                                @if($video->is_published)
                                    <span class="badge" style="background-color: #0d6efd;">เผยแพร่</span>
                                @else
                                    <span class="badge" style="background-color: #6c757d;">ร่าง</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-video fa-2x" style="color: #6c757d;"></i>
                        <p class="text-muted mb-0">ยังไม่มีวิดีโอ</p>
                    </div>
                @endforelse
                <div class="text-center mt-3">
                    <a href="{{ route('admin.videos.index') }}" class="btn btn-sm" style="background-color: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6;">ดูทั้งหมด</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection