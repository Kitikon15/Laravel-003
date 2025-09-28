@extends('layouts.admin')

@section('title', 'แก้ไขวิดีโอ')
@section('page-title', 'แก้ไขวิดีโอ')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.videos.index') }}">วิดีโอ</a></li>
                <li class="breadcrumb-item active" aria-current="page">แก้ไขวิดีโอ</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> แก้ไขวิดีโอ</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.videos.update', $video->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title_th" class="form-label">หัวข้อ (ไทย) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="title_th" name="title_th" value="{{ old('title_th', $video->title_th) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="title_en" class="form-label">หัวข้อ (อังกฤษ)</label>
                                <input type="text" class="form-control form-control-custom" id="title_en" name="title_en" value="{{ old('title_en', $video->title_en) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description_th" class="form-label">คำอธิบาย (ไทย)</label>
                                <textarea class="form-control form-control-custom" id="description_th" name="description_th" rows="4">{{ old('description_th', $video->description_th) }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description_en" class="form-label">คำอธิบาย (อังกฤษ)</label>
                                <textarea class="form-control form-control-custom" id="description_en" name="description_en" rows="4">{{ old('description_en', $video->description_en) }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="video_url" class="form-label">URL วิดีโอ <span class="text-danger">*</span></label>
                                <input type="url" class="form-control form-control-custom" id="video_url" name="video_url" value="{{ old('video_url', $video->video_url) }}" placeholder="https://www.youtube.com/watch?v=..." required>
                                <div class="form-text">รองรับ YouTube, Vimeo หรือลิงก์วิดีโอโดยตรง</div>
                                
                                @if($video->video_url)
                                    <div class="mt-3">
                                        <label class="form-label">Preview:</label>
                                        <div class="ratio ratio-16x9">
                                            @if(Str::contains($video->video_url, 'youtube.com') || Str::contains($video->video_url, 'youtu.be'))
                                                <iframe src="{{ $video->video_url }}" allowfullscreen></iframe>
                                            @else
                                                <video controls>
                                                    <source src="{{ $video->video_url }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="publish_date" class="form-label">วันที่เผยแพร่ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-custom" id="publish_date" name="publish_date" value="{{ old('publish_date', $video->publish_date->format('Y-m-d')) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="duration" class="form-label">ระยะเวลา</label>
                                <input type="text" class="form-control form-control-custom" id="duration" name="duration" value="{{ old('duration', $video->duration) }}" placeholder="เช่น 5:30">
                            </div>
                            
                            <div class="mb-3">
                                <label for="view_count" class="form-label">จำนวนผู้ชม</label>
                                <input type="number" class="form-control form-control-custom" id="view_count" name="view_count" value="{{ old('view_count', $video->view_count) }}" min="0">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">สถานะ</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $video->is_published) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">เผยแพร่</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="thumbnail_url" class="form-label">ภาพประกอบ</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="thumbnail_url" name="thumbnail_url" value="{{ old('thumbnail_url', $video->thumbnail_url) }}" placeholder="URL ของภาพ">
                                    <button class="btn btn-outline-secondary" type="button">เลือก</button>
                                </div>
                                @if($video->thumbnail_url)
                                    <div class="mt-2">
                                        <img src="{{ $video->thumbnail_url }}" alt="Thumbnail" class="img-fluid" style="max-height: 150px;">
                                    </div>
                                @endif
                                <div class="form-text">ขนาดที่แนะนำ: 1280x720 พิกเซล</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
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