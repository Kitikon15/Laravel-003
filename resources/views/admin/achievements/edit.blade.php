@extends('layouts.admin')

@section('title', 'แก้ไขผลงานนักศึกษา')
@section('page-title', 'แก้ไขผลงานนักศึกษา')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.achievements.index') }}">ผลงานนักศึกษา</a></li>
                <li class="breadcrumb-item active" aria-current="page">แก้ไขผลงาน</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> แก้ไขผลงานนักศึกษา</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.achievements.update', $achievement->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title_th" class="form-label">หัวข้อ (ไทย) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="title_th" name="title_th" value="{{ old('title_th', $achievement->title_th) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="title_en" class="form-label">หัวข้อ (อังกฤษ)</label>
                                <input type="text" class="form-control form-control-custom" id="title_en" name="title_en" value="{{ old('title_en', $achievement->title_en) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description_th" class="form-label">คำอธิบาย (ไทย)</label>
                                <textarea class="form-control form-control-custom" id="description_th" name="description_th" rows="4">{{ old('description_th', $achievement->description_th) }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description_en" class="form-label">คำอธิบาย (อังกฤษ)</label>
                                <textarea class="form-control form-control-custom" id="description_en" name="description_en" rows="4">{{ old('description_en', $achievement->description_en) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="achievement_date" class="form-label">วันที่ได้รับ</label>
                                <input type="date" class="form-control form-control-custom" id="achievement_date" name="achievement_date" value="{{ old('achievement_date', $achievement->achievement_date ? $achievement->achievement_date->format('Y-m-d') : '') }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">ประเภท <span class="text-danger">*</span></label>
                                <select class="form-control form-control-custom" id="category" name="category" required>
                                    <option value="">เลือกประเภท</option>
                                    <option value="competition" {{ old('category', $achievement->category) == 'competition' ? 'selected' : '' }}>การแข่งขัน</option>
                                    <option value="research" {{ old('category', $achievement->category) == 'research' ? 'selected' : '' }}>งานวิจัย</option>
                                    <option value="internship" {{ old('category', $achievement->category) == 'internship' ? 'selected' : '' }}>ฝึกงาน</option>
                                    <option value="project" {{ old('category', $achievement->category) == 'project' ? 'selected' : '' }}>โปรเจกต์</option>
                                    <option value="scholarship" {{ old('category', $achievement->category) == 'scholarship' ? 'selected' : '' }}>ทุนการศึกษา</option>
                                    <option value="other" {{ old('category', $achievement->category) == 'other' ? 'selected' : '' }}>อื่นๆ</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="student_name" class="form-label">ชื่อนักศึกษา</label>
                                <input type="text" class="form-control form-control-custom" id="student_name" name="student_name" value="{{ old('student_name', $achievement->student_name) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">สถานะ</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $achievement->is_published) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">เผยแพร่</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image_url" class="form-label">ภาพประกอบ</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="image_url" name="image_url" value="{{ old('image_url', $achievement->image_url) }}" placeholder="URL ของภาพ">
                                    <button class="btn btn-outline-secondary" type="button">เลือก</button>
                                </div>
                                @if($achievement->image_url)
                                    <div class="mt-2">
                                        <img src="{{ $achievement->image_url }}" alt="Achievement Image" class="img-fluid" style="max-height: 150px;">
                                    </div>
                                @endif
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
                                <i class="fas fa-save me-1"></i> บันทึกการเปลี่ยนแปลง
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection