@extends('layouts.admin')

@section('title', 'เพิ่มวิดีโอ')
@section('page-title', 'เพิ่มวิดีโอ')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.videos.index') }}">วิดีโอ</a></li>
                <li class="breadcrumb-item active" aria-current="page">เพิ่มวิดีโอ</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> เพิ่มวิดีโอใหม่</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.videos.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title_th" class="form-label">หัวข้อ (ไทย) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="title_th" name="title_th" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="title_en" class="form-label">หัวข้อ (อังกฤษ)</label>
                                <input type="text" class="form-control form-control-custom" id="title_en" name="title_en">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description_th" class="form-label">คำอธิบาย (ไทย)</label>
                                <textarea class="form-control form-control-custom" id="description_th" name="description_th" rows="4"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description_en" class="form-label">คำอธิบาย (อังกฤษ)</label>
                                <textarea class="form-control form-control-custom" id="description_en" name="description_en" rows="4"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="video_url" class="form-label">URL วิดีโอ <span class="text-danger">*</span></label>
                                <input type="url" class="form-control form-control-custom" id="video_url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required>
                                <div class="form-text">รองรับ YouTube, Vimeo หรือลิงก์วิดีโอโดยตรง</div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="publish_date" class="form-label">วันที่เผยแพร่ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-custom" id="publish_date" name="publish_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="duration" class="form-label">ระยะเวลา</label>
                                <input type="text" class="form-control form-control-custom" id="duration" name="duration" placeholder="เช่น 5:30">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">สถานะ</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" checked>
                                        <label class="form-check-label" for="is_published">เผยแพร่</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="thumbnail_url" class="form-label">ภาพประกอบ</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="thumbnail_url" name="thumbnail_url" placeholder="URL ของภาพ">
                                    <button class="btn btn-outline-secondary" type="button">เลือก</button>
                                </div>
                                <div class="form-text">ขนาดที่แนะนำ: 1280x720 พิกเซล</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="view_count" class="form-label">จำนวนผู้ชม</label>
                                <input type="number" class="form-control form-control-custom" id="view_count" name="view_count" value="0" min="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> ยกเลิก
                        </a>
                        <div>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-save me-1"></i> บันทึก
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection