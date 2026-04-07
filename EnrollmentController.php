<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index() {
        $enrollments = Enrollment::with('course')->latest()->paginate(10);
        return view('enrollments.index', compact('enrollments'));
    }

    public function create() {
        $courses = Course::all();
        return view('enrollments.create', compact('courses'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'student_name'  => 'required|string|max:255',
            'student_email' => 'required|email',
            'student_phone' => 'required|string',
            'course_id'     => 'required|exists:courses,id',
        ]);

        Enrollment::create($data);
        return redirect()->route('enrollments.index')->with('success', 'Đăng ký học viên thành công!');
    }

    public function destroy(Enrollment $enrollment) {
        $enrollment->delete();
        return redirect()->route('enrollments.index')->with('success', 'Đã xóa bản ghi!');
    }
}