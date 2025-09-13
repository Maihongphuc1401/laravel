<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản - Nike Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-purple-100 via-pink-100 to-yellow-100 min-h-screen flex items-center justify-center">

    <div class="bg-white max-w-lg w-full p-8 rounded-2xl shadow-2xl transform transition hover:scale-105">
        <h2 class="text-4xl font-extrabold text-center text-pink-600 mb-8">Đăng ký tài khoản</h2>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg shadow">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('site.register.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Họ tên</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 shadow transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 shadow transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Số điện thoại</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 shadow transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tên đăng nhập</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 shadow transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Mật khẩu</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 shadow transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 shadow transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Địa chỉ</label>
                <textarea name="address" rows="3" required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 shadow transition">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ảnh đại diện (tuỳ chọn)</label>
                <input type="file" name="avatar"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-pink-100 file:text-pink-700 file:rounded hover:file:bg-pink-200 focus:outline-none shadow transition">
            </div>

            <div>
                <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 to-pink-600 text-white py-3 rounded-lg font-semibold hover:from-pink-600 hover:to-pink-700 transition duration-300 shadow-lg">
                    Đăng ký
                </button>
            </div>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('site.login') }}" class="text-pink-600 hover:underline text-sm">
                Đã có tài khoản? <span class="font-medium">Đăng nhập ngay</span>
            </a>
        </div>
    </div>

</body>
</html>
