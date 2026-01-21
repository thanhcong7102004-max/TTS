<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query()->where('status', Course::STATUS_PUBLISHED)->with(['instructor','category']);

        if ($q = $request->query('q')) {
            $query->where('title', 'like', '%' . $q . '%');
        }

        if ($cat = $request->query('category')) {
            $query->where('category_id', $cat);
        }

        $courses = $query->orderBy('title')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('home', compact('courses','categories'));
    }
}
