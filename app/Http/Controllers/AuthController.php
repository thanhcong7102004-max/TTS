<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập tên đăng nhập',
            'name.unique' => 'Tên đăng nhập này đã được sử dụng',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email này đã được sử dụng',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 4 ký tự',
            'password.confirmed' => 'Xác nhận mật khẩu không trùng khớp',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_STUDENT,
            'status' => User::STATUS_ACTIVE,
        ]);

        Auth::login($user);
        $this->syncCart($user);

        return $this->redirectByRole($user);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ], [
            'name.required' => 'Vui lòng nhập email hoặc tên đăng nhập',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        // Check if the input 'name' is an email or a username
        $loginField = filter_var($request->name, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $credentials = [
            $loginField => $request->name,
            'password' => $request->password,
        ];

        if (!Auth::attempt($credentials, $request->boolean('remember')))
        {
            return back()->withErrors(['name' => 'Tên đăng nhập / Email hoặc mật khẩu không chính xác'])->withInput();
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $this->syncCart($user);

        if ($user->status !== User::STATUS_ACTIVE) {
            Auth::logout();
            return redirect()->route('login.form')->withErrors(['account' => 'Tài khoản của bạn đã bị khóa.']);
        }

        return $this->redirectByRole($user);
    }

    private function syncCart($user)
    {
        $sessionCart = session('cart', []);
        foreach ($sessionCart as $courseId) {
            CartItem::updateOrCreate([
                'user_id' => $user->id,
                'course_id' => $courseId,
            ]);
        }
        session()->forget('cart');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Đã đăng xuất thành công');
    }

    protected function redirectByRole(User $user)
    {
        return redirect()->route('home')->with('success', 'Chào mừng quay trở lại, ' . $user->name . '!');
    }
}
