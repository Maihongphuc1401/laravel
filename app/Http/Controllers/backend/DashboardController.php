<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;



class DashboardController extends Controller
{
    function index()
    { 
            // Đếm số lượng sản phẩm, đơn hàng, người dùng
            $product_count = Product::count();
            $order_count = Order::count();
            $user_count = User::count();    
            // Dữ liệu biểu đồ doanh thu (giả lập, cần thay thế bằng dữ liệu thực tế)
            $chart_labels = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5'];
            $chart_data = [5000000, 10000000, 15000000, 20000000, 25000000];
    
            return view('backend.dashboard.index', compact(
                'product_count', 'order_count', 'user_count', 'chart_labels', 'chart_data'
            ));
        
    }
}
