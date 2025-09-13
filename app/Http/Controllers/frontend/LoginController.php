<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Hiển thị form đăng nhập
    public function showForm()
    {
        return view('frontend.login');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Đăng nhập thành công!');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng.',
        ])->onlyInput('email');
    }

    // Đăng xuất
public function logout(Request $request)
{
    Auth::logout();  // Đăng xuất người dùng
    $request->session()->invalidate();  // Xóa session
    $request->session()->regenerateToken();  // Tạo token mới để tránh CSRF

    return redirect()->route('site.home');  // Chuyển hướng về trang chủ sau khi đăng xuất
}

    
}
