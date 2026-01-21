<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Jobs\SendOrderCompletedNotification;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session('cart', []); // array of course ids
        $courses = Course::whereIn('id', $cart)->get();
        $total = $courses->sum(function($c){ return $c->sale_price ?? $c->price; });

        return view('checkout', compact('courses','total'));
    }

    public function addToCart(Request $request, Course $course)
    {
        // If course is free, enroll immediately
        if ($course->price == 0) {
            Auth::user()->courses()->syncWithoutDetaching([$course->id]);
            return redirect()->route('learn.show', $course->slug)->with('status', 'Đã đăng ký khóa học miễn phí thành công!');
        }

        $cart = session('cart', []);
        if (!in_array($course->id, $cart)) {
            $cart[] = $course->id;
            session(['cart' => $cart]);
        }
        
        return redirect()->route('checkout.show');
    }

    public function process(CheckoutRequest $request)
    {
        $user = Auth::user();
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('home')->with('status', 'Giỏ hàng trống.');
        }

        $courses = Course::whereIn('id', $cart)->get();
        $total = $courses->sum(function($c){ return $c->sale_price ?? $c->price; });

        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $total,
            'payment_method' => $request->payment_method,
            'status' => $request->payment_method === 'fake' ? 'completed' : 'pending',
        ]);

        foreach ($courses as $course) {
            OrderItem::create([
                'order_id' => $order->id,
                'course_id' => $course->id,
                'price' => $course->sale_price ?? $course->price,
            ]);
        }

        // Attach courses to user
        $user->courses()->syncWithoutDetaching($courses->pluck('id')->toArray());

        // Send order completion email (queued)
        if ($order->status === 'completed') {
            SendOrderCompletedNotification::dispatch($order);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('home')->with('status', 'Đơn hàng đặt thành công!');
    }
}

