@extends('layouts.admin')

@section('title', 'แก้ไขข่าวสาร')
@section('page-title', 'แก้ไขข่าวสาร')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">ข่าวสาร</a></li>
                <li class="breadcrumb-item active" aria-current="page">แก้ไขข่าวสาร</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> แก้ไขข่าวสาร</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.news.update', $news->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title_th" class="form-label">หัวข้อ (ไทย) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="title_th" name="title_th" value="{{ old('title_th', $news->title_th) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="title_en" class="form-label">หัวข้อ (อังกฤษ)</label>
                                <input type="text" class="form-control form-control-custom" id="title_en" name="title_en" value="{{ old('title_en', $news->title_en) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="content_th" class="form-label">เนื้อหา (ไทย) <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-custom" id="content_th" name="content_th" rows="6" required>{{ old('content_th', $news->content_th) }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content_en" class="form-label">เนื้อหา (อังกฤษ)</label>
                                <textarea class="form-control form-control-custom" id="content_en" name="content_en" rows="6">{{ old('content_en', $news->content_en) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="publish_date" class="form-label">วันที่เผยแพร่ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-custom" id="publish_date" name="publish_date" value="{{ old('publish_date', $news->publish_date->format('Y-m-d')) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">หมวดหมู่</label>
                                <select class="form-control form-control-custom" id="category" name="category">
                                    <option value="news" {{ old('category', $news->category) == 'news' ? 'selected' : '' }}>ข่าวสาร</option>
                                    <option value="activity" {{ old('category', $news->category) == 'activity' ? 'selected' : '' }}>กิจกรรม</option>
                                    <option value="announcement" {{ old('category', $news->category) == 'announcement' ? 'selected' : '' }}>ประกาศ</option>
                                    <option value="research" {{ old('category', $news->category) == 'research' ? 'selected' : '' }}>งานวิจัย</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">สถานะ</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">เผยแพร่</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">ข่าวเด่น</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_home" name="is_home" value="1" {{ old('is_home', $news->is_home) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_home">แสดงหน้าแรก</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cover_image" class="form-label">ภาพปก</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="cover_image" name="cover_image" value="{{ old('cover_image', $news->cover_image) }}" placeholder="URL ของภาพ">
                                    <button class="btn btn-outline-secondary" type="button">เลือก</button>
                                </div>
                                @if($news->cover_image)
                                    <div class="mt-2">
                                        <img src="{{ $news->cover_image }}" alt="Cover Image" class="img-fluid" style="max-height: 150px;">
                                    </div>
                                @endif
                                <div class="form-text">ขนาดที่แนะนำ: 1200x630 พิกเซล</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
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