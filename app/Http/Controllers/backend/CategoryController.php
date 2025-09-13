<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    // Hiển thị danh sách danh mục
    public function index()
    {
        $list = Category::latest()->paginate(10);
        return view("backend.category.index", ['list' => $list]);
    }

    // Hiển thị form thêm mới
    public function create()
    {
        $categories = Category::all();
        return view("backend.category.create", compact('categories'));
    }

    // Xử lý thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->parent_id = $request->parent_id ?? 0;
        $category->sort_order = $request->sort_order ?? 0;
        $category->description = $request->description;
        $category->status = $request->status ?? 1;

        // Xử lý ảnh
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = $category->slug . '-' . time() . '.' . $extension;
    
            $folderPath = public_path('assets/images/categories');
            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }
    
            $file->move($folderPath, $filename);
    
            $category->image = $filename;
        }

        $category->save();
        return redirect()->route('category.index')->with('success', 'Thêm danh mục thành công!');
    }

    // Hiển thị form chỉnh sửa
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::all(); // Để hiển thị danh mục cha (nếu có)
        return view('backend.category.edit', compact('category', 'categories'));
    }

    // Cập nhật danh mục
    public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $category->update([
        'name' => $request->name,
        'image' => $request->hasFile('image') ? $request->file('image')->store('public/images') : $category->image,
        'parent_id' => $request->parent_id,
        'description' => $request->description,
        'status' => $request->status,
    ]);
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $extension = $file->getClientOriginalExtension();
        $filename = $category->slug . '.' . $extension;

        $folderPath = public_path('assets/images/categories');

        // Xóa ảnh cũ nếu tồn tại
        if ($category->image) {
            $oldImagePath = $folderPath . '/' . $category->image;
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
        }

        // Lưu ảnh mới
        $file->move($folderPath, $filename);

        // Gán tên file mới vào thumbnail
        $category->image = $filename;
    }

    $category->save();
    

    return redirect()->route('category.index')->with('success', 'Cập nhật danh mục thành công!');
}

    // Xóa mềm danh mục
    public function destroy(string $id)
    {
        $category = Category::withTrashed()->find($id);
        if ($category == null) {
            return redirect()->route('category.trash')->with('error', 'Không tìm thấy thông tin');
        }
        $path_delete = public_path('assets/images/categories/' . $category->image);
        if ($category->forceDelete()) {
            if (File::exists($path_delete)) {
                File::delete($path_delete);
            }
        }
        return redirect()->route('category.trash')->with('success', 'Đã xóa vĩnh viễn sản phẩm.');
    }

    // Đổi trạng thái (ẩn/hiện)
    public function status(string $id)
    {
        $category = Category::findOrFail($id);
        $category->status = $category->status == 1 ? 0 : 1;
        $category->save();
        return redirect()->route('category.index')->with('success', 'Đã cập nhật trạng thái danh mục!');
    }
    public function trash()
{
    // Lấy danh mục đã xóa (dùng onlyTrashed để lấy danh mục đã bị xóa mềm)
    $list = Category::select('id', 'name', 'slug', 'image', 'parent_id', 'status', 'deleted_at')
        ->orderBy('created_at', 'desc')
        ->onlyTrashed() // Lấy danh mục đã bị xóa mềm
        ->paginate(5); // Phân trang

    return view('backend.category.trash', compact('list'));
}
public function restore($id)
{
    $category = Category::withTrashed()->findOrFail($id);
    $category->restore();

    return redirect()->route('category.trash')->with('success', 'Khôi phục danh mục thành công!');
}
public function delete(string $id)
{
    $category = Category::find($id);
    if ($category == null) {
        return redirect()->route('category.index')->with('error', 'không tìm thấy thông tin');
    }
    $category->delete();
    return redirect()->route('category.trash')->with('success', 'xóa vào thùng rác thành công');
}

}
