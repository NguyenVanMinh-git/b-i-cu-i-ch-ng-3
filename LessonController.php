<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('course')->latest()->paginate(10);
        return view('lessons.index', compact('lessons'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('lessons.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'course_id' => 'required|exists:courses,id',
            'content' => 'nullable',
        ]);

        Lesson::create($data);
        return redirect()->route('lessons.index')->with('success', 'Thêm bài học thành công!');
    }

    // --- HÀM SỬA (Hiển thị form) ---
    public function edit(Lesson $lesson)
    {
        $courses = Course::all();
        return view('lessons.edit', compact('lesson', 'courses'));
    }

    // --- HÀM CẬP NHẬT (Lưu thay đổi) ---
    public function update(Request $request, Lesson $lesson)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'course_id' => 'required|exists:courses,id',
            'content' => 'nullable',
        ]);

        $lesson->update($data);
        return redirect()->route('lessons.index')->with('success', 'Cập nhật bài học thành công!');
    }

    // --- HÀM XÓA (Fix lỗi Undefined method destroy) ---
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('lessons.index')->with('success', 'Đã xóa bài học thành công!');
    }
}