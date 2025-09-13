<?php

namespace App\Http\Controllers\backend;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Product::select(
            'product.id',
            'product.thumbnail',
            'product.name as product_name',
            'category.name as category_name',
            'brand.name as brand_name',
            'product.status'
        )
            ->join('category', 'product.category_id', '=', 'category.id')
            ->join('brand', 'product.brand_id', '=', 'brand.id')
            ->orderBy('product.created_at', 'desc')
            ->paginate(5);

        return view("backend.product.index", ['list' => $list]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::select('id', 'name')->orderBy('sort_order')->get();
        $brand = Brand::select('id', 'name')->orderBy('name')->get();
        
        return view("backend.product.create", compact('category', 'brand'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {

        $product = new Product();
        $product->name = $request->name;
        $product->detail = $request->detail;
        $product->name = $request->name;
        $product->slug = Str::of($request->name)->slug('-');
        $product->description = $request->description;
        $product->price_root = $request->price_root;
        $product->price_sale = $request->price_sale;
        $product->qty = $request->qty;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = $product->slug . '-' . time() . '.' . $extension;
    
            $folderPath = public_path('assets/images/products');
            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }
    
            $file->move($folderPath, $filename);
    
            $product->thumbnail = $filename;
        }
        $product->created_by = Auth::id() ?? 1;
        $product->created_at = date('Y-m-d H:1:5');
        $product->status = $request->status;
        $product->save();
        return redirect()->route('product.index')->with('thongbao', 'Thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $product = Product::find($id);
    if ($product == null) {
        return redirect()->route('product.index')->with('error', 'không tìm thấy thông tin');
    }

    $category = Category::select('id', 'name')->orderBy('sort_order')->get();
    $brand = Brand::select('id', 'name')->orderBy('name')->get();

    $list = Product::select('product.id', 'thumbnail', 'product.name', 'category.name as categoryname', 'brand.name as brandname', 'product.status')
        ->join('category', 'product.category_id', '=', 'category.id')
        ->join('brand', 'product.brand_id', '=', 'brand.id')
        ->orderBy('product.created_at', 'desc')
        ->paginate(5);

    return view('backend.product.edit', compact('product', 'category', 'brand', 'list'));
}

    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $product = Product::find($id);
    if ($product == null) {
        return redirect()->route('product.index')->with('error', 'Không tìm thấy thông tin');
    }

    $product->name = $request->name;
    $product->slug = Str::of($request->name)->slug('-');
    $product->description = $request->description;
    $product->detail = $request->detail;
    $product->price_root = $request->price_root;
    $product->price_sale = $request->price_sale;
    $product->qty = $request->qty;
    $product->category_id = $request->category_id;
    $product->brand_id = $request->brand_id;
    $product->status = $request->status;
    $product->updated_by = Auth::id() ?? 1;
    $product->updated_at = now();

    // Nếu có upload ảnh mới
    if ($request->hasFile('thumbnail')) {
        $file = $request->file('thumbnail');
        $extension = $file->getClientOriginalExtension();
        $filename = $product->slug . '.' . $extension;

        $folderPath = public_path('assets/images/products');

        // Xóa ảnh cũ nếu tồn tại
        if ($product->thumbnail) {
            $oldImagePath = $folderPath . '/' . $product->thumbnail;
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
        }

        // Lưu ảnh mới
        $file->move($folderPath, $filename);

        // Gán tên file mới vào thumbnail
        $product->thumbnail = $filename;
    }

    $product->save();

    return redirect()->route('product.index')->with('success', 'Cập nhật sản phẩm thành công!');
}

    public function search(Request $request)
    {
        $query = Product::query();

        // Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lọc theo thương hiệu
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Lấy danh sách sản phẩm với phân trang
        $product_list = $query->paginate(9);

        // Kiểm tra nếu là yêu cầu AJAX
        if ($request->ajax()) {
            return response()->json([
                'products' => $product_list->items(),
                'pagination' => view('frontend.product.pagination', compact('product_list'))->render(),
            ]);
        }

        // Nếu không phải yêu cầu AJAX, trả về toàn bộ dữ liệu (bao gồm danh mục và thương hiệu)
        $category_list = Category::where('status', 1)->orderBy('sort_order')->get();
        $brand_list = Brand::where('status', 1)->orderBy('sort_order')->get();

        return view('frontend.product', compact('product_list', 'category_list', 'brand_list'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::withTrashed()->find($id);
        if ($product == null) {
            return redirect()->route('product.trash')->with('error', 'Không tìm thấy thông tin');
        }
        $path_delete = public_path('assets/images/products/' . $product->thumbnail);
        if ($product->forceDelete()) {
            if (File::exists($path_delete)) {
                File::delete($path_delete);
            }
        }
        return redirect()->route('product.trash')->with('success', 'Đã xóa vĩnh viễn sản phẩm.');
    }
    public function trash()
    {
        $list = Product::select('product.id', 'thumbnail', 'product.name', 'category.name as categoryname', 'brand.name as brandname', 'product.status')
            ->join('category', 'product.category_id', '=', 'category.id')
            ->join('brand', 'product.brand_id', '=', 'brand.id')
            ->orderBy('product.created_at', 'desc')
            ->onlyTrashed()
            ->paginate(5);
        return view('backend.product.trash', compact('list'));
    }
    public function restore(string $id)
    {
        $product = Product::withTrashed()->find($id);
        if (!$product) {
            return redirect()->route('product.trash')->with('error', 'Không tìm thấy sản phẩm để khôi phục.');
        }
        $product->restore();
        return redirect()->route('product.index')->with('success', 'Sản phẩm đã được khôi phục thành công.');
    }
    public function status(string $id)
    {
        $product = Product::find($id);
        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'không tìm thấy thông tin');
        }
        $product->status = ($product->status == 1) ? 0 : 1;
        $product->created_by = Auth::id() ?? 1;
        $product->created_at = date('Y-m-d H:1:5');
        $product->save();
        return redirect()->route('product.index')->with('success', 'Cập nhật thành công');
    }
    public function delete(string $id)
    {
        $product = Product::find($id);
        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'không tìm thấy thông tin');
        }
        $product->delete();
        return redirect()->route('product.trash')->with('success', 'xóa vào thùng rác thành công');
    }
}
