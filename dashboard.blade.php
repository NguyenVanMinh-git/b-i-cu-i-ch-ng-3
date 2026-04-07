@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Bảng điều khiển hệ thống</h3>

    <!-- Hàng thống kê tổng quan -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Tổng khóa học</small>
                        <h2 class="fw-bold mb-0">{{ $totalCourses }}</h2>
                    </div>
                    <i class="fas fa-book-open fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Tổng bài học</small>
                        <h2 class="fw-bold mb-0">{{ $totalLessons }}</h2>
                    </div>
                    <i class="fas fa-graduation-cap fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Lượt đăng ký</small>
                        <h2 class="fw-bold mb-0">{{ $totalEnrollments }}</h2>
                    </div>
                    <i class="fas fa-user-plus fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-dark p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Tổng doanh thu</small>
                        <h2 class="fw-bold mb-0">{{ number_format($totalRevenue) }}đ</h2>
                    </div>
                    <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Bảng Đăng ký gần đây -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i>Hoạt động đăng ký mới nhất</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Tên học viên</th>
                                    <th>Khóa học</th>
                                    <th>Thời gian</th>
                                    <th class="text-end pe-3">Giá trị</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentEnrollments as $en)
                                <tr>
                                    <td class="ps-3">{{ $en->student_name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $en->course->name }}</span></td>
                                    <td class="text-muted small">{{ $en->created_at->diffForHumans() }}</td>
                                    <td class="text-end pe-3 fw-bold text-success">{{ number_format($en->course->price) }}đ</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-center py-3">
                    <a href="{{ route('enrollments.index') }}" class="small text-decoration-none">Xem tất cả lịch sử</a>
                </div>
            </div>
        </div>

        <!-- Danh sách khóa học mới -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Khóa học mới thêm</h6>
                </div>
                <div class="card-body">
                    @foreach($recentCourses as $course)
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $course->image ? asset('storage/' . $course->image) : 'https://via.placeholder.com/50' }}" 
                             class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                        <div>
                            <div class="fw-bold small">{{ $course->name }}</div>
                            <div class="text-danger small fw-bold">{{ number_format($course->price) }}đ</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection