<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $list = Menu::paginate(5);
        return view('backend.menu.index', ['list' => $list]);
    }

    public function create()
    {
        return view('backend.menu.create');
    }

    public function store(Request $request)
    {
        // Validate dữ liệu trước khi lưu
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        // Lưu dữ liệu vào database
        Menu::create([
            'name' => $validated['name'],
            'link' => $validated['link'],
            'status' => $validated['status'],
            'created_by' => auth()->id() ?? 1, // hoặc giá trị mặc định nếu chưa có auth
            'updated_by' => auth()->id() ?? 1,
        ]);

        // Sau khi lưu xong, chuyển về trang danh sách + thông báo thành công
        return redirect()->route('menu.index')->with('success', 'Thêm menu thành công!');
    }

    public function edit(string $id)
    {
        $menu = Menu::findOrFail($id);
        return view('backend.menu.edit', ['menu' => $menu]);
    }

    public function update(Request $request, $id)
{
    // Validate dữ liệu
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'link' => 'required|string|max:255',
        'status' => 'required|in:0,1',
    ]);

    // Tìm menu theo id
    $menu = Menu::findOrFail($id);

    // Cập nhật thông tin
    $menu->update([
        'name' => $validated['name'],
        'link' => $validated['link'],
        'status' => $validated['status'],
        'updated_by' => auth()->id() ?? 1, // lấy ID người dùng nếu có
    ]);

    // Quay lại trang danh sách kèm thông báo
    return redirect()->route('menu.index')->with('success', 'Cập nhật menu thành công!');
}


    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu đã được xóa.');
    }

    public function status(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->status = !$menu->status;
        $menu->save();

        return redirect()->route('menu.index')->with('success', 'Trạng thái Menu đã được thay đổi.');
    }

    public function trash()
    {
        $trashed = Menu::onlyTrashed()->paginate(5);
        return view('backend.menu.trash', ['trashed' => $trashed]);
    }

    public function restore(string $id)
    {
        $menu = Menu::onlyTrashed()->findOrFail($id);
        $menu->restore();

        return redirect()->route('menu.trash')->with('success', 'Menu đã được phục hồi.');
    }

    public function forceDelete(string $id)
    {
        $menu = Menu::onlyTrashed()->findOrFail($id);
        $menu->forceDelete();

        return redirect()->route('menu.trash')->with('success', 'Menu đã bị xóa vĩnh viễn.');
    }
}
