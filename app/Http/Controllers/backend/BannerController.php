<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index()
    {
        $list = Banner::paginate(5);
        return view('backend.banner.index', ['list' => $list]);
    }

    public function create()
    {
        return view('backend.banner.create');
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Kiểm tra hình ảnh với định dạng và kích thước
        'description' => 'nullable|string|max:500',
        'status' => 'required|boolean',
    ]);

    // Loại bỏ _token khỏi dữ liệu gửi lên để tránh lỗi mass assignment
    $data = $request->except('_token');

    // Thêm thông tin người tạo vào dữ liệu

    // Tạo banner mới
    Banner::create($data);

    return redirect()->route('banner.index')->with('success', 'Banner đã được tạo.');
}

public function edit(string $id)
{
    // Tìm banner theo ID
    $banner = Banner::findOrFail($id);

    // Trả về view với dữ liệu banner
    return view('backend.banner.edit', ['banner' => $banner]);
}

   public function update(Request $request, string $id)
{
$request->validate([
    'name' => 'required|string|max:255',
    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Kiểm tra hình ảnh với định dạng và kích thước
    'description' => 'nullable|string|max:500',
    'status' => 'required|boolean',
]);


    $banner = Banner::findOrFail($id);

    // Loại bỏ _token khỏi dữ liệu gửi lên để tránh lỗi mass assignment
    $data = $request->except('_token');

    $banner->update($data);

    return redirect()->route('banner.index')->with('success', 'Banner đã được cập nhật.');
}


    public function destroy(string $id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();

        return redirect()->route('banner.index')->with('success', 'Banner đã được xóa.');
    }

    public function status(string $id)
    {
        $banner = Banner::findOrFail($id);
        $banner->status = !$banner->status;
        $banner->save();

        return redirect()->route('banner.index')->with('success', 'Trạng thái banner đã được thay đổi.');
    }

    public function trash()
    {
        $trashed = Banner::onlyTrashed()->paginate(5);
        return view('backend.banner.trash', ['trashed' => $trashed]);
    }

   public function restore(string $id)
{
    // Lấy banner từ bảng đã xóa mềm (soft delete)
    $banner = Banner::onlyTrashed()->findOrFail($id);

    // Phục hồi banner
    $banner->restore();

    return redirect()->route('banner.trash')->with('success', 'Banner đã được phục hồi.');
}


    public function forceDelete(string $id)
    {
        $banner = Banner::onlyTrashed()->findOrFail($id);
        $banner->forceDelete();

        return redirect()->route('banner.trash')->with('success', 'Banner đã bị xóa vĩnh viễn.');
    }
}
