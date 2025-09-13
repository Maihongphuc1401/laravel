<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list=Brand::latest()->paginate(10);
        return view("backend.brand.index",['list'=>$list]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::all();
        return view("backend.brand.create", compact('brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image',
        ]);

        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name);
        $brand->sort_order = $request->sort_order ?? 0;
        $brand->description = $request->description;
        $brand->status = $request->status ?? 1;

        // Xử lý ảnh
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = $brand->slug . '-' . time() . '.' . $extension;
    
            $folderPath = public_path('assets/images/brands');
            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }
    
            $file->move($folderPath, $filename);
    
            $brand->image = $filename;
        }

        $brand->save();
        return redirect()->route('brand.index')->with('success', 'Thêm thương hiệu thành công!');
    }
    public function status(string $id)
    {
        $brand = Brand::findOrFail($id);
        $brand->status = $brand->status == 1 ? 0 : 1;
        $brand->save();
        return redirect()->route('brand.index')->with('success', 'Đã cập nhật trạng thái danh mục!');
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
        $brand = Brand::findOrFail($id);
        $brands = Brand::all(); 
        return view('backend.brand.edit', compact('brand', 'brands'));    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
    
        $brand->update([
            'name' => $request->name,
            'image' => $request->hasFile('image') ? $request->file('image')->store('public/images') : $brand->image,
            'description' => $request->description,
            'status' => $request->status,
        ]);
        
    
        return redirect()->route('brand.index')->with('success', 'Cập nhật danh mục thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::withTrashed()->find($id);
        if ($brand == null) {
            return redirect()->route('brand.trash')->with('error', 'Không tìm thấy thông tin');
        }
        $path_delete = public_path('assets/images/brands/' . $brand->image);
        if ($brand->forceDelete()) {
            if (File::exists($path_delete)) {
                File::delete($path_delete);
            }
        }
        return redirect()->route('brand.trash')->with('success', 'Đã xóa vĩnh viễn sản phẩm.');
    }
    public function trash()
{
    $list = Brand::onlyTrashed()->orderBy('created_at', 'desc')->paginate(10);
    return view('backend.brand.trash', compact('list'));
}
public function delete(string $id)
{
    $brand = Brand::find($id);
    if ($brand == null) {
        return redirect()->route('brand.index')->with('error', 'không tìm thấy thông tin');
    }
    $brand->delete();
    return redirect()->route('brand.trash')->with('success', 'xóa vào thùng rác thành công');
}
public function restore($id)
{
    $brand = Brand::withTrashed()->findOrFail($id);
    $brand->restore();

    return redirect()->route('brand.trash')->with('success', 'Khôi phục danh mục thành công!');
}
}
