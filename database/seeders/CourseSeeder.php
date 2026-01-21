<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $instructors = User::where('role', User::ROLE_INSTRUCTOR)->get();
        $categories = \App\Models\Category::all();

        $courses = [
            ['title' => 'Nền Tảng Laravel', 'price' => 29.99, 'sale_price' => 19.99],
            ['title' => 'PHP Nâng Cao', 'price' => 39.99, 'sale_price' => 29.99],
            ['title' => 'Thành Thạo React.js', 'price' => 34.99, 'sale_price' => 24.99],
            ['title' => 'Cơ Bản Vue.js', 'price' => 29.99, 'sale_price' => 19.99],
            ['title' => 'Python cho Khoa Học Dữ Liệu', 'price' => 44.99, 'sale_price' => 34.99],
            ['title' => 'Học Máy 101', 'price' => 49.99, 'sale_price' => 39.99],
            ['title' => 'Nguyên Tắc Thiết Kế UI', 'price' => 24.99, 'sale_price' => 14.99],
            ['title' => 'Docker & Kubernetes', 'price' => 39.99, 'sale_price' => 29.99],
            ['title' => 'Giải Pháp Cloud AWS', 'price' => 54.99, 'sale_price' => 44.99],
            ['title' => 'Hướng Dẫn JavaScript Hoàn Chỉnh', 'price' => 34.99, 'sale_price' => 24.99],
        ];

        foreach ($courses as $index => $courseData) {
            Course::create([
                'title' => $courseData['title'],
                'slug' => Str::slug($courseData['title']),
                'price' => $courseData['price'],
                'sale_price' => $courseData['sale_price'],
                'short_description' => 'Học ' . $courseData['title'] . ' từ đầu với các ví dụ thực tế.',
                'content' => 'Khóa học toàn diện này bao gồm tất cả các khía cạnh của ' . $courseData['title'] . '. Bạn sẽ học từ các khái niệm cơ bản đến các kỹ thuật nâng cao.',
                'status' => Course::STATUS_PUBLISHED,
                'instructor_id' => $instructors[$index % $instructors->count()]->id,
                'category_id' => $categories[$index % $categories->count()]->id,
            ]);
        }
    }
}
