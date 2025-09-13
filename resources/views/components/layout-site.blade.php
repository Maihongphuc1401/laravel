<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Nike Shop' }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Nike Shop Website" name="description">

    <!-- Favicon -->
    <link href="{{ asset('img/favicon.ico')}}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background-color: #0d1b2a; /* Xanh đậm sang trọng */
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
        }

        .navbar-brand span:first-child {
            color: #fca311; /* Cam nổi bật */
        }

        .navbar-brand span:last-child {
            color: #fff;
        }

        .nav-link {
            color: #fff !important;
            margin-right: 1rem;
        }

        .nav-link:hover {
            color: #fca311 !important;
        }

        .btn-outline-light:hover {
            background-color: #fca311;
            border-color: #fca311;
            color: #fff;
        }

        /* Footer */
        footer {
            background-color: #0d1b2a;
            color: #ddd;
            padding: 50px 0;
        }

        footer h5 {
            color: #fca311;
            margin-bottom: 20px;
        }

        footer a {
            color: #ddd;
            text-decoration: none;
        }

        footer a:hover {
            color: #fca311;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            margin-right: 10px;
            text-align: center;
            border-radius: 50%;
            background-color: #fca311;
            color: #fff;
            transition: 0.3s;
        }

        .social-icons a:hover {
            background-color: #fff;
            color: #fca311;
        }

        /* Main content */
        main.container {
            background-color: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
            margin-bottom: 30px;
        }
    </style>

    {{ $header ?? '' }}
</head>

<body>
<header>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand">
                <span>Nike</span>
                <span>Shop</span>
            </a>
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <x-main-menu/>

               <div class="ms-auto d-flex align-items-center">
    @if(auth()->check())
        @php
            $user = auth()->user();
            $avatar = $user->avatar ? asset('uploads/avatar/' . $user->avatar) : asset('img/default-avatar.png');
        @endphp

        <span class="navbar-text text-light me-2 d-none d-md-inline">
           {{ $user->name }}
        </span>

        <a href="#" class="me-2">
            <img src="{{ $avatar }}" alt="Avatar" class="rounded-circle" width="40" height="40" style="object-fit: cover; border: 2px solid #fca311;">
        </a>

        <form action="{{ route('site.logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Đăng xuất</button>
        </form>
    @else
        <a href="{{ route('site.login') }}" class="btn btn-outline-light btn-sm">Đăng nhập</a>
    @endif
</div>
            </div>
        </div>
    </nav>
</header>

<main class="container">
    {{ $slot }}
</main>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>Về chúng tôi</h5>
                <p>Chuyên cung cấp giày Nike chính hãng, chất lượng cao, phong cách hiện đại, mang đến sự tự tin và đẳng cấp cho bạn.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <h5>Liên kết nhanh</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('site.home') }}"><i class="fas fa-home me-2"></i>Trang chủ</a></li>
                    <li><a href="{{ route('site.product') }}"><i class="fas fa-shopping-bag me-2"></i>Sản phẩm</a></li>
                    <li><a href="{{ route('site.contact') }}"><i class="fas fa-envelope me-2"></i>Liên hệ</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h5>Thông tin liên hệ</h5>
                <p><i class="fas fa-envelope me-2"></i>info@nikeshop.com</p>
                <p><i class="fas fa-phone me-2"></i>0123 456 789</p>
                <p><i class="fas fa-map-marker-alt me-2"></i>123 Đường ABC, Quận XYZ, TP. HCM</p>
            </div>
        </div>

        <div class="text-center pt-3 mt-3 border-top">
            <small>&copy; {{ date('Y') }} Nike Shop. Tất cả quyền được bảo lưu.</small>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{ $footer ?? '' }}
</body>
</html>
