@extends('layouts.admin')

@section('title', 'จัดการข่าวสาร')
@section('page-title', 'จัดการข่าวสาร')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #0d6efd; text-decoration: none;">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">ข่าวสาร</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus-circle me-1"></i> เพิ่มข่าวสาร
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom card">
            <div class="card-header" style="background-color: #0d6efd; color: white; border-bottom: 1px solid #dee2e6;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-newspaper me-2"></i> ข่าวสาร</h5>
                    <div>
                        <button class="btn btn-sm" style="background-color: rgba(255, 255, 255, 0.2); color: white; border: none;"><i class="fas fa-sync-alt"></i></button>
                        <button class="btn btn-sm ms-1" style="background-color: rgba(255, 255, 255, 0.2); color: white; border: none;"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Records per page & Search -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <label for="records_per_page" class="me-2 mb-0">Show</label>
                            <select id="records_per_page" class="form-control form-control-sm me-2" style="width: auto;">
                                <option>20</option>
                                <option>50</option>
                                <option>100</option>
                            </select>
                            <span>records</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background-color: #f8f9fa; border: 1px solid #dee2e6; color: #0d6efd;">Search:</span>
                            </div>
                            <input type="text" class="form-control form-control-custom" placeholder="ค้นหา...">
                        </div>
                    </div>
                </div>

                <!-- News Table -->
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th>ID <i class="fas fa-sort ms-1"></i></th>
                                <th>News Name <i class="fas fa-sort ms-1"></i></th>
                                <th>Date <i class="fas fa-sort ms-1"></i></th>
                                <th><i class="fas fa-home me-1"></i>Home <i class="fas fa-sort ms-1"></i></th>
                                <th><i class="fas fa-check me-1"></i>Active <i class="fas fa-sort ms-1"></i></th>
                                <th><i class="fas fa-star me-1"></i>Latest <i class="fas fa-sort ms-1"></i></th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($news as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ Str::limit($item->title_th, 80, '...') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d H:i:s') }}</td>
                                <td>
                                    @if($item->is_home)
                                        <span class="badge" style="background-color: #0d6efd;">Yes</span>
                                    @else
                                        <span class="badge" style="background-color: #6c757d;">No</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge" style="background-color: #0d6efd;">Yes</span>
                                    @else
                                        <span class="badge" style="background-color: #6c757d;">No</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->is_latest)
                                        <span class="badge" style="background-color: #0d6efd;">Yes</span>
                                    @else
                                        <span class="badge" style="background-color: #6c757d;">No</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn-sm" style="background-color: #f8f9fa; color: #0d6efd; border: 1px solid #dee2e6;" title="แก้ไข">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm ms-1" style="background-color: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6;" title="ดูรายละเอียด">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm ms-1" style="background-color: #f8f9fa; color: #28a745; border: 1px solid #dee2e6;" title="เพิ่มเติม">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                        <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="d-inline ms-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background-color: #f8f9fa; color: #dc3545; border: 1px solid #dee2e6;" title="ลบ" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบข่าวสารนี้?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $news->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Optional: Add JS for sorting, search, etc.
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Admin News Page Loaded');
    });
</script>
@endsection