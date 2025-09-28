@extends('layouts.admin')

@section('title', 'แก้ไขข้อมูลอาจารย์')
@section('page-title', 'แก้ไขข้อมูลอาจารย์')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.faculty.index') }}">อาจารย์</a></li>
                <li class="breadcrumb-item active" aria-current="page">แก้ไขข้อมูลอาจารย์</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> แก้ไขข้อมูลอาจารย์</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.faculty.update', $faculty->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name_th" class="form-label">ชื่อ-นามสกุล (ไทย) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="name_th" name="name_th" value="{{ old('name_th', $faculty->name_th) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="name_en" class="form-label">ชื่อ-นามสกุล (อังกฤษ)</label>
                                <input type="text" class="form-control form-control-custom" id="name_en" name="name_en" value="{{ old('name_en', $faculty->name_en) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="title_th" class="form-label">ตำแหน่ง (ไทย) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="title_th" name="title_th" value="{{ old('title_th', $faculty->title_th) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="title_en" class="form-label">ตำแหน่ง (อังกฤษ)</label>
                                <input type="text" class="form-control form-control-custom" id="title_en" name="title_en" value="{{ old('title_en', $faculty->title_en) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="department_th" class="form-label">ภาควิชา (ไทย)</label>
                                <input type="text" class="form-control form-control-custom" id="department_th" name="department_th" value="{{ old('department_th', $faculty->department_th) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="department_en" class="form-label">ภาควิชา (อังกฤษ)</label>
                                <input type="text" class="form-control form-control-custom" id="department_en" name="department_en" value="{{ old('department_en', $faculty->department_en) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="bio_th" class="form-label">ข้อมูลส่วนตัว (ไทย)</label>
                                <textarea class="form-control form-control-custom" id="bio_th" name="bio_th" rows="4">{{ old('bio_th', $faculty->bio_th) }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="bio_en" class="form-label">ข้อมูลส่วนตัว (อังกฤษ)</label>
                                <textarea class="form-control form-control-custom" id="bio_en" name="bio_en" rows="4">{{ old('bio_en', $faculty->bio_en) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="email" class="form-label">อีเมล</label>
                                <input type="email" class="form-control form-control-custom" id="email" name="email" value="{{ old('email', $faculty->email) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">โทรศัพท์</label>
                                <input type="text" class="form-control form-control-custom" id="phone" name="phone" value="{{ old('phone', $faculty->phone) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="website" class="form-label">เว็บไซต์</label>
                                <input type="url" class="form-control form-control-custom" id="website" name="website" value="{{ old('website', $faculty->website) }}" placeholder="https://">
                            </div>
                            
                            <div class="mb-3">
                                <label for="research_areas" class="form-label">สาขาที่สนใจ</label>
                                <textarea class="form-control form-control-custom" id="research_areas" name="research_areas" rows="3">{{ old('research_areas', $faculty->research_areas) }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">สถานะ</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $faculty->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">ใช้งาน</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="sort_order" class="form-label">ลำดับการแสดง</label>
                                <input type="number" class="form-control form-control-custom" id="sort_order" name="sort_order" value="{{ old('sort_order', $faculty->sort_order) }}" min="0">
                            </div>
                            
                            <div class="mb-3">
                                <label for="image_url" class="form-label">ภาพโปรไฟล์</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="image_url" name="image_url" value="{{ old('image_url', $faculty->image_url) }}" placeholder="URL ของภาพ">
                                    <button class="btn btn-outline-secondary" type="button">เลือก</button>
                                </div>
                                @if($faculty->image_url)
                                    <div class="mt-2">
                                        <img src="{{ $faculty->image_url }}" alt="Profile Image" class="img-fluid rounded-circle" style="max-height: 150px;">
                                    </div>
                                @endif
                                <div class="form-text">ขนาดที่แนะนำ: 400x400 พิกเซล</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.faculty.index') }}" class="btn btn-secondary">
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