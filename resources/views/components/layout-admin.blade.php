<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$header ?? 'TRANG QUẢN LÝ'}}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    {{$header ?? ''}}
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
    <header class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-md">
        <div class="container mx-auto flex justify-end items-center h-14 px-4">
            @if(Auth::check())
                <div class="flex items-center space-x-3">
                    <span class="text-white font-semibold">
                        <i class="fa fa-user mr-1"></i> {{ Auth::user()->name }}
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-white hover:text-yellow-300 transition">
                            <i class="fa fa-power-off"></i> Đăng xuất
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('admin.login') }}" class="text-white hover:text-yellow-300 transition">
                    <i class="fa fa-sign-in-alt"></i> Đăng nhập
                </a>
            @endif
        </div>
    </header>

    <main class="flex">
        <!-- Sidebar -->
        <aside class="w-1/5 bg-indigo-700 min-h-screen p-4 shadow-lg rounded-r-2xl">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-12">
            </div>
            <ul class="space-y-2">
                <li>
                    <a href="{{route('admin.dashboard')}}" class="flex items-center p-2 text-white hover:bg-indigo-500 rounded-lg transition">
                        <i class="fa fa-desktop mr-2"></i> Bảng điều khiển
                    </a>
                </li>
                <li>
                    <div class="p-2 text-white font-semibold">Quản lý sản phẩm</div>
                    <ul class="ml-4 space-y-1">
                        <li><a href="{{route('product.index')}}" class="block p-2 text-indigo-100 hover:bg-indigo-500 rounded transition"><i class="fa fa-caret-right fa-fw"></i> Sản phẩm</a></li>
                        <li><a href="{{route('category.index')}}" class="block p-2 text-indigo-100 hover:bg-indigo-500 rounded transition"><i class="fa fa-caret-right fa-fw"></i> Danh mục</a></li>
                        <li><a href="{{route('brand.index')}}" class="block p-2 text-indigo-100 hover:bg-indigo-500 rounded transition"><i class="fa fa-caret-right fa-fw"></i> Thương hiệu</a></li>
                    </ul>
                </li>
                <li>
                    <div class="p-2 text-white font-semibold">Quản lý bài viết</div>
                    <ul class="ml-4 space-y-1">
                        <li><a href="{{route('post.index')}}" class="block p-2 text-indigo-100 hover:bg-indigo-500 rounded transition"><i class="fa fa-caret-right fa-fw"></i> Bài viết</a></li>
                        <li><a href="{{route('topic.index')}}" class="block p-2 text-indigo-100 hover:bg-indigo-500 rounded transition"><i class="fa fa-caret-right fa-fw"></i> Chủ đề</a></li>
                    </ul>
                </li>
                <li>
                    <div class="p-2 text-white font-semibold">Giao diện</div>
                    <ul class="ml-4 space-y-1">
                        <li><a href="{{route('menu.index')}}" class="block p-2 text-indigo-100 hover:bg-indigo-500 rounded transition"><i class="fa fa-caret-right fa-fw"></i> Menu</a></li>
                        <li><a href="{{route('banner.index')}}" class="block p-2 text-indigo-100 hover:bg-indigo-500 rounded transition"><i class="fa fa-caret-right fa-fw"></i> Banner</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{route('contact.index')}}" class="flex items-center p-2 text-white hover:bg-indigo-500 rounded-lg transition">
                        <i class="fa fa-phone mr-2"></i> Liên hệ
                    </a>
                </li>
                <li>
                    <a href="{{route('order.index')}}" class="flex items-center p-2 text-white hover:bg-indigo-500 rounded-lg transition">
                        <i class="fa fa-shopping-cart mr-2"></i> Đơn hàng
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center p-2 text-white hover:bg-indigo-500 rounded-lg transition">
                        <i class="fa fa-address-book mr-2"></i> Khách hàng
                    </a>
                </li>
                <li>
                    <a href="{{route('user.index')}}" class="flex items-center p-2 text-white hover:bg-indigo-500 rounded-lg transition">
                        <i class="fa fa-id-card mr-2"></i> Thành viên
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <section class="w-4/5 p-6">
            <div class="bg-white p-6 rounded-lg shadow-md min-h-[80vh]">
                {{$slot}}
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-purple-600 to-indigo-600 mt-4">
        <div class="text-center text-white py-4">
            Copyright © 2025 MAI HONG PHUC. All rights reserved.
        </div>
    </footer>

    {{$footer ?? ''}}

</body>
</html>
