<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminCourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::with(['instructor','category'])->orderBy('title')->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    public function create(): View
    {
        $instructors = User::where('role', 'instructor')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.courses.create', compact('instructors','categories'));
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', 'Đã thêm khóa học mới thành công.');
    }

    public function edit(Course $course): View
    {
        $instructors = User::where('role', 'instructor')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.courses.edit', compact('course','instructors','categories'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            // delete old
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success', 'Đã cập nhật khóa học thành công.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Đã xóa khóa học.');
    }

    public function toggleStatus(Course $course): RedirectResponse
    {
        $course->status = $course->status === Course::STATUS_PUBLISHED ? Course::STATUS_DRAFT : Course::STATUS_PUBLISHED;
        $course->save();
        return redirect()->route('admin.courses.index')->with('success', 'Đã cập nhật trạng thái khóa học.');
    }
}
