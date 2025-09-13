<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Hiển thị form đăng nhập admin.
     */
    public function login()
    {
        return view('backend.auth.login');
    }

    /**
     * Xử lý đăng nhập admin.
     */
    public function dologin(Request $request)
    {
        // Validate dữ liệu đầu vào
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập hoặc email.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Chuẩn bị mảng thông tin đăng nhập
        $credentials = filter_var($username, FILTER_VALIDATE_EMAIL)
            ? ['email' => $username, 'password' => $password]
            : ['username' => $username, 'password' => $password];

        // Dùng guard admin (chuẩn bị sẵn nếu sau này tách guard)
        if (Auth::attempt($credentials)) {
            return redirect()->route('admin.dashboard')->with('success', 'ĐĂNG NHẬP THÀNH CÔNG');
        }

        return redirect()->back()->withInput()->with('error', 'ĐĂNG NHẬP THẤT BẠI. Vui lòng kiểm tra lại thông tin.');
    }

    /**
     * Xử lý đăng xuất admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Xóa session, regenerate token tránh session hijacking
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'ĐÃ ĐĂNG XUẤT');
    }
}
