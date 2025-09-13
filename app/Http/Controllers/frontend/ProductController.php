<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $isAjax = $request->ajax();
        $productQuery = Product::where('status', 1);

        // Lọc theo danh mục (bao gồm danh mục con)
        if ($request->filled('category')) {
            $categoryIds = $this->getAllChildCategoryIds($request->category);
            $productQuery->whereIn('category_id', $categoryIds);
        }

        // Lọc theo thương hiệu
        if ($request->filled('brand')) {
            $productQuery->where('brand_id', $request->brand);
        }

        // Phân trang kết quả
        $product_list = $productQuery->orderBy('created_at', 'desc')->paginate(4);

        // Nếu là Ajax request -> trả về partial view
        if ($isAjax) {
            return view('frontend.product-ajax', compact('product_list'));
        }

        // Nếu là trang đầu tiên -> load thêm dữ liệu danh mục, thương hiệu
        $category_list = Category::where('status', 1)->orderBy('sort_order')->get();
        $brand_list = Brand::where('status', 1)->orderBy('sort_order')->get();

        return view('frontend.product', compact('product_list', 'category_list', 'brand_list'));
    }

    /**
     * Lấy danh sách tất cả ID danh mục con (đệ quy).
     */
    private function getAllChildCategoryIds($parentId)
    {
        $ids = [$parentId];
        $childCategories = Category::where('status', 1)->where('parent_id', $parentId)->pluck('id');

        foreach ($childCategories as $childId) {
            $ids = array_merge($ids, $this->getAllChildCategoryIds($childId));
        }

        return $ids;
    }

    /**
     * Chi tiết sản phẩm.
     */
    public function detail($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
    
        // Lấy danh sách sản phẩm liên quan (cùng danh mục, loại trừ chính nó)
        $relatedProducts = Product::where('status', 1)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
    
        $categories = Category::all();
        $brands = Brand::all();
    
        return view('frontend.product_detail', compact('product', 'categories', 'brands', 'relatedProducts'));
    }
    
}
