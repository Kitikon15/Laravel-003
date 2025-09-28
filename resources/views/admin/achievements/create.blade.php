@extends('layouts.admin')

@section('title', 'เพิ่มผลงานนักศึกษา')
@section('page-title', 'เพิ่มผลงานนักศึกษา')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.achievements.index') }}">ผลงานนักศึกษา</a></li>
                <li class="breadcrumb-item active" aria-current="page">เพิ่มผลงาน</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> เพิ่มผลงานนักศึกษาใหม่</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.achievements.store') }}" method="POST">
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
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="achievement_date" class="form-label">วันที่ได้รับ</label>
                                <input type="date" class="form-control form-control-custom" id="achievement_date" name="achievement_date">
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">ประเภท <span class="text-danger">*</span></label>
                                <select class="form-control form-control-custom" id="category" name="category" required>
                                    <option value="">เลือกประเภท</option>
                                    <option value="competition">การแข่งขัน</option>
                                    <option value="research">งานวิจัย</option>
                                    <option value="internship">ฝึกงาน</option>
                                    <option value="project">โปรเจกต์</option>
                                    <option value="scholarship">ทุนการศึกษา</option>
                                    <option value="other">อื่นๆ</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="student_name" class="form-label">ชื่อนักศึกษา</label>
                                <input type="text" class="form-control form-control-custom" id="student_name" name="student_name">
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
                                <label for="image_url" class="form-label">ภาพประกอบ</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="image_url" name="image_url" placeholder="URL ของภาพ">
                                    <button class="btn btn-outline-secondary" type="button">เลือก</button>
                                </div>
                                <div class="form-text">ขนาดที่แนะนำ: 800x600 พิกเซล</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.achievements.index') }}" class="btn btn-secondary">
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