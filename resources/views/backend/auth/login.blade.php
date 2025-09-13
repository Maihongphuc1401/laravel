<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập quản trị</title>

    <!-- Thư viện ngoài -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-image: url('{{ asset('assets/images/thumb-1920-647552.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .backdrop-blur {
            backdrop-filter: blur(20px);
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md rounded-2xl p-8 shadow-2xl backdrop-blur border border-white/20 bg-gradient-to-br from-white/10 to-white/20">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-extrabold text-black drop-shadow">Đăng nhập quản trị</h2>
            <p class="text-sm text-gray-200 mt-1">Vui lòng điền thông tin để tiếp tục</p>
        </div>

        <form action="{{ route('admin.dologin') }}" method="post" class="space-y-5">
            @csrf

            <div>
                <label for="username" class="block text-sm font-semibold text-black mb-1">Tên đăng nhập</label>
                <input type="text" name="username" id="username"
                       class="w-full rounded-lg border border-gray-300 p-3 focus:outline-none focus:ring-2 focus:ring-orange-400 bg-white/80">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-white mb-1">Mật khẩu</label>
                <input type="password" name="password" id="password"
                       class="w-full rounded-lg border border-gray-300 p-3 focus:outline-none focus:ring-2 focus:ring-orange-400 bg-white/80">
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 bg-orange-500 hover:bg-orange-600 transition text-white font-bold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105">
                Đăng nhập
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-xs text-gray-300">© 2025 Mai Hồng Phúc. All rights reserved.</p>
        </div>
    </div>

</body>
</html>
