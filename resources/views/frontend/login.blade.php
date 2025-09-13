<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Nike Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-blue-100 via-blue-200 to-blue-300 min-h-screen flex items-center justify-center">

    <div class="bg-white max-w-md w-full p-8 rounded-2xl shadow-2xl transition transform hover:scale-105">
        <h2 class="text-4xl font-extrabold text-center text-blue-600 mb-8">Đăng nhập</h2>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg shadow">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('site.login.submit') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 shadow transition">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">Mật khẩu</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 shadow transition">
            </div>

            <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300 shadow-lg">
                Đăng nhập
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('site.register') }}" class="text-blue-600 hover:underline text-sm">
                Chưa có tài khoản? <span class="font-medium">Đăng ký ngay</span>
            </a>
        </div>
    </div>

</body>
</html>
