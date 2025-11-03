@extends('admin.layout')

@section('title', 'จัดการข่าวประชาสัมพันธ์')
@section('page-title', 'จัดการข่าวประชาสัมพันธ์')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">ข่าวประชาสัมพันธ์</h3>
        <a href="{{ route('admin.posts.create') }}" class="admin-btn admin-btn-primary">
            <i class="fas fa-plus mr-2"></i> เพิ่มข่าวใหม่
        </a>
    </div>
    
    <div class="admin-card p-6">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>หัวเรื่อง</th>
                        <th>สร้างเมื่อ</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ Str::limit($post->title, 50) }}</td>
                        <td>{{ $post->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="admin-btn admin-btn-secondary text-sm">
                                    <i class="fas fa-edit mr-1"></i> แก้ไข
                                </a>
                                <form action="{{ route('admin.posts.delete', $post->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn admin-btn-danger text-sm" onclick="return confirm('คุณต้องการลบข่าวนี้หรือไม่?')">
                                        <i class="fas fa-trash mr-1"></i> ลบ
                                    </button>
                                </form>
                                <a href="{{ route('admission') }}" class="admin-btn admin-btn-success text-sm">
                                    <i class="fas fa-eye mr-1"></i> ดูหน้าเว็บ
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-500">
                            <i class="fas fa-newspaper text-4xl mb-4"></i>
                            <p>ไม่มีข่าวประชาสัมพันธ์</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($posts->hasPages())
        <div class="mt-6">
            {{ $posts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection