<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    
    public function showForm()
    {
        return view('frontend.register');
    }

    // Xử lý dữ liệu gửi từ form
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:user,email',
            'phone'    => 'required|string|max:20|unique:user,phone',
            'username' => 'required|string|max:255|unique:user,username',
            'password' => 'required|string|min:6|confirmed',
            'address'  => 'required|string|max:1000',
        ]);

        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'username'   => $request->username,
            'password'   => Hash::make($request->password),
            'address'    => $request->address,
            'avatar'     => 'default.png', // hoặc xử lý upload nếu cần
            'roles'      => 'customer',
            'created_by' => 0,
            'status'     => 1,
        ]);

        return redirect()->back()->with('success', 'Đăng ký thành công!');
    }
}
