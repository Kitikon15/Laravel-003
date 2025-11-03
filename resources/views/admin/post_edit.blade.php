@extends('admin.layout')

@section('title', 'แก้ไขข่าวประชาสัมพันธ์')
@section('page-title', 'แก้ไขข่าวประชาสัมพันธ์')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="admin-card p-6">
        <form method="POST" action="{{ route('admin.posts.update', $post->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-6">
                <label class="admin-form-label">หัวเรื่อง</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" class="admin-form-control" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="admin-form-label">เนื้อหา</label>
                <textarea name="content" rows="10" class="admin-form-control" required>{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.posts') }}" class="admin-btn admin-btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> กลับ
                </a>
                <button type="submit" class="admin-btn admin-btn-primary">
                    <i class="fas fa-save mr-2"></i> อัปเดต
                </button>
            </div>
        </form>
    </div>
</div>
@endsection