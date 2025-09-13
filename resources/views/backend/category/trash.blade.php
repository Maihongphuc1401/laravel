<x-layout-admin>
    <div class="content-wrapper p-6 bg-gray-100 min-h-screen">
        <!-- Header -->
        <div class="border border-blue-300 mb-5 rounded-lg p-5 shadow-md bg-white flex justify-between items-center">
            <h2 class="text-3xl font-semibold text-blue-600">Thùng Rác Danh Mục</h2>
            <div class="flex space-x-3">
                <a href="{{ route('category.index') }}"
                    class="bg-blue-500 px-5 py-2 rounded-xl text-white flex items-center shadow-md hover:bg-blue-600 transition">
                    <i class="fa fa-arrow-left mr-2"></i> Quay lại
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="border border-blue-300 rounded-lg shadow-md overflow-hidden bg-white">
            <table class="w-full border-collapse">
                <thead class="bg-blue-50 text-gray-700">
                    <tr>
                        <th class="border border-gray-300 p-4 text-center">Hình ảnh</th>
                        <th class="border border-gray-300 p-4 text-center">Tên danh mục</th>
                        <th class="border border-gray-300 p-4 text-center">Slug</th>
                        <th class="border border-gray-300 p-4 text-center">ID</th>
                        <th class="border border-gray-300 p-4 text-center">Trạng thái</th>
                        <th class="border border-gray-300 p-4 text-center">Chức năng</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border border-gray-300 p-4 text-center">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" class="w-16 h-16 object-cover rounded-md shadow">
                                @else
                                    <span class="text-gray-400 italic">Không có ảnh</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 p-4 text-center font-semibold text-gray-700">
                                {{ $item->name }}
                            </td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->slug }}</td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->id }}</td>

                            <td class="border border-gray-300 p-4 text-center">
                                <a href="{{ route('category.status', ['category' => $item->id]) }}" class="text-xl">
                                    @if ($item->status == 1)
                                        <i class="fa fa-toggle-on text-green-500 text-2xl"></i>
                                    @else
                                        <i class="fa fa-toggle-off text-gray-400 text-2xl"></i>
                                    @endif
                                </a>
                            </td>
                            <td class="border border-gray-300 p-4 text-center flex justify-center space-x-4">
                                <!-- Khôi phục danh mục -->
                                <form action="{{ route('category.restore', ['category' => $item->id]) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục danh mục này?');">
                                    @csrf
                                    @method('POST') <!-- Phương thức POST -->
                                    <button type="submit" class="text-xl text-green-500 hover:text-green-600 transition">
                                        <i class="fa fa-undo"></i> Khôi phục
                                    </button>
                                </form>
                                <!-- Xóa vĩnh viễn danh mục -->
                                <form action="{{ route('category.destroy', ['category' => $item->id]) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn danh mục này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xl text-red-600 hover:text-red-700 transition">
                                        <i class="fa fa-trash"></i> Xóa Vĩnh Viễn
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="border-t border-blue-300 rounded-lg p-4">
                <div> {{ $list->links() }}</div> <!-- Hiển thị phân trang -->
            </div>
        </div>
    </div>
</x-layout-admin>
