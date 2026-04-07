<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // 1. Thống kê tổng quan
        $totalCourses = Course::count();
        $totalLessons = Lesson::count();
        $totalEnrollments = Enrollment::count();
        
        // Tính doanh thu an toàn qua Eloquent Relationship
        $totalRevenue = Enrollment::with('course')->get()->sum(function($en) {
            return $en->course->price ?? 0;
        });

        // 2. Lấy 5 lượt đăng ký mới nhất
        $recentEnrollments = Enrollment::with('course')->latest()->take(5)->get();

        // 3. Lấy danh sách khóa học (có xử lý tìm kiếm)
        $recentCourses = Course::when($search, function($query, $search) {
            return $query->where('name', 'LIKE', "%{$search}%");
        })->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalCourses', 'totalLessons', 'totalEnrollments', 
            'totalRevenue', 'recentEnrollments', 'recentCourses', 'search'
        ));
    }
}