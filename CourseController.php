<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // Quan trọng để sửa lỗi slug

class CourseController extends Controller
{
    /**
     * Hiển thị danh sách khóa học
     */
    public function index()
    {
        $courses = Course::latest()->paginate(6);
        return view('courses.index', compact('courses'));
    }

    /**
     * CHỖ BỊ THIẾU: Hàm hiển thị trang thêm khóa học
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Hàm lưu dữ liệu (Đã sửa lỗi NOT NULL slug)
     */
    public function store(Request $request)
    {
        // 1. Validate dữ liệu
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'price'  => 'required|numeric|min:0',
            'status' => 'required|in:draft,published',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Bạn chưa nhập tên khóa học.',
            'price.required' => 'Bạn chưa nhập giá tiền.',
        ]);

        try {
            // 2. Tự động tạo Slug từ Name để tránh lỗi SQL NOT NULL
            $validated['slug'] = Str::slug($request->name);

            // Xử lý trùng slug (thêm số đuôi nếu trùng)
            $slugCount = Course::where('slug', 'LIKE', $validated['slug'] . '%')->count();
            if ($slugCount > 0) {
                $validated['slug'] .= '-' . ($slugCount + 1);
            }

            // 3. Xử lý upload ảnh
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('courses', 'public');
                $validated['image'] = $path;
            }

            // 4. Lưu vào Database
            Course::create($validated);

            return redirect()->route('courses.index')->with('success', 'Thêm khóa học thành công!');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    /**
     * Hiển thị trang sửa khóa học
     */
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * Cập nhật khóa học
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name'   => 'required|max:255',
            'price'  => 'required|numeric|min:0',
            'status' => 'required|in:draft,published',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        // Cập nhật lại slug nếu tên thay đổi
        $validated['slug'] = Str::slug($request->name);

        $course->update($validated);
        return redirect()->route('courses.index')->with('success', 'Cập nhật thành công!');
    }

    /**
     * Xóa khóa học
     */
    public function destroy(Course $course)
    {
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Đã xóa khóa học!');
    }
}