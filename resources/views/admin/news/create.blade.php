@extends('layouts.admin')

@section('title', 'เพิ่มข่าวสาร')
@section('page-title', 'เพิ่มข่าวสาร')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #ff6b35; text-decoration: none;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}" style="color: #ff6b35; text-decoration: none;">ข่าวสาร</a></li>
                <li class="breadcrumb-item active" aria-current="page">เพิ่มข่าวสาร</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header" style="background-color: #fffaf5; border-bottom: 1px solid #ffe5d9;">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2" style="color: #ff6b35;"></i> เพิ่มข่าวสารใหม่</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.news.store') }}" method="POST">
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
                                <label for="content_th" class="form-label">เนื้อหา (ไทย) <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-custom" id="content_th" name="content_th" rows="6" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content_en" class="form-label">เนื้อหา (อังกฤษ)</label>
                                <textarea class="form-control form-control-custom" id="content_en" name="content_en" rows="6"></textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="publish_date" class="form-label">วันที่เผยแพร่ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-custom" id="publish_date" name="publish_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">หมวดหมู่</label>
                                <select class="form-control form-control-custom" id="category" name="category">
                                    <option value="news">ข่าวสาร</option>
                                    <option value="activity">กิจกรรม</option>
                                    <option value="announcement">ประกาศ</option>
                                    <option value="research">งานวิจัย</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">สถานะ</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" checked>
                                        <label class="form-check-label" for="is_published">เผยแพร่</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1">
                                        <label class="form-check-label" for="is_featured">ข่าวเด่น</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_home" name="is_home" value="1">
                                        <label class="form-check-label" for="is_home">แสดงหน้าแรก</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cover_image" class="form-label">ภาพปก</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="cover_image" name="cover_image" placeholder="URL ของภาพ">
                                    <button class="btn" style="background-color: #fffaf5; color: #ff6b35; border: 1px solid #ffe5d9;" type="button">เลือก</button>
                                </div>
                                <div class="form-text">ขนาดที่แนะนำ: 1200x630 พิกเซล</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.news.index') }}" class="btn" style="background-color: #fffaf5; color: #ff6b35; border: 1px solid #ffe5d9;">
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