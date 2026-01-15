<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostCollection;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of posts
     */
    public function index()
    {
        try {
            $posts = Post::where('user_id', auth('api')->id())
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return response()->json([
                'status' => true,
                'data' => PostResource::collection($posts->items()),
                'pagination' => [
                    'total' => $posts->total(),
                    'per_page' => $posts->perPage(),
                    'current_page' => $posts->currentPage(),
                    'last_page' => $posts->lastPage(),
                    'from' => $posts->firstItem(),
                    'to' => $posts->lastItem(),
                ],
                'message' => 'Lấy danh sách bài viết thành công',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'Lỗi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created post
     */
    public function store(StorePostRequest $request)
    {
        try {
            $post = Post::create([
                'title' => $request->title,
                'content' => $request->content,
                'user_id' => auth('api')->id(),
            ]);

            return response()->json([
                'status' => true,
                'data' => new PostResource($post),
                'message' => 'Tạo bài viết thành công',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'Lỗi tạo bài viết: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified post
     */
    public function show(Post $post)
    {
        try {
            // Kiểm tra quyền
            if ($post->user_id !== auth('api')->id()) {
                return response()->json([
                    'status' => false,
                    'data' => null,
                    'message' => 'Bạn không có quyền xem bài viết này',
                ], 403);
            }

            return response()->json([
                'status' => true,
                'data' => new PostResource($post),
                'message' => 'Lấy bài viết thành công',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'Lỗi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified post
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        try {
            // Kiểm tra quyền
            if ($post->user_id !== auth('api')->id()) {
                return response()->json([
                    'status' => false,
                    'data' => null,
                    'message' => 'Bạn không có quyền chỉnh sửa bài viết này',
                ], 403);
            }

            $post->update([
                'title' => $request->title,
                'content' => $request->content,
            ]);

            return response()->json([
                'status' => true,
                'data' => new PostResource($post),
                'message' => 'Cập nhật bài viết thành công',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'Lỗi cập nhật: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified post
     */
    public function destroy(Post $post)
    {
        try {
            // Kiểm theo quyền
            if ($post->user_id !== auth('api')->id()) {
                return response()->json([
                    'status' => false,
                    'data' => null,
                    'message' => 'Bạn không có quyền xóa bài viết này',
                ], 403);
            }

            $post->delete();

            return response()->json([
                'status' => true,
                'data' => null,
                'message' => 'Xóa bài viết thành công',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'Lỗi xóa: ' . $e->getMessage(),
            ], 500);
        }
    }
}
