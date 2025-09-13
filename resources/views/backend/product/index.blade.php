<x-layout-admin>
    <div class="content-wrapper p-6 bg-gray-100 min-h-screen">
        <!-- Header -->
        <div class="border border-blue-300 mb-5 rounded-lg p-5 shadow-md bg-white flex justify-between items-center">
            <h2 class="text-3xl font-semibold text-blue-600">Quản lý sản phẩm</h2>
            <div class="flex space-x-3">
                <a href="{{ route('product.create') }}"
                    class="bg-green-500 px-5 py-2 rounded-xl text-white flex items-center shadow-md hover:bg-green-600 transition">
                    <i class="fa fa-plus mr-2"></i> Thêm
                </a>
                <a href="{{ route('product.trash')}}"
                    class="bg-red-500 px-5 py-2 rounded-xl text-white flex items-center shadow-md hover:bg-red-600 transition">
                    <i class="fa fa-trash mr-2"></i> Thùng rác
                </a>
            </div>
        </div>
        <!-- Table -->
        <div class="border border-blue-300 rounded-lg shadow-md overflow-hidden bg-white">
            <table class="w-full border-collapse">
                <thead class="bg-blue-50 text-gray-700">
                    <tr>
                        <th class="border border-gray-300 p-4 text-center">Hình ảnh</th>
                        <th class="border border-gray-300 p-4 text-center">Tên sản phẩm</th>
                        <th class="border border-gray-300 p-4 text-center">Danh mục</th>
                        <th class="border border-gray-300 p-4 text-center">Thương hiệu</th>
                        <th class="border border-gray-300 p-4 text-center">Trạng thái</th>
                        <th class="border border-gray-300 p-4 text-center">Chức năng</th>
                        <th class="border border-gray-300 p-4 text-center">ID</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border border-gray-300 p-4 text-center">
                                <img src="{{ asset('assets/images/products/' . $item->thumbnail) }}"
                                    class="w-16 h-16 object-cover rounded-md shadow">
                            </td>
                            <td class="border border-gray-300 p-4 text-center font-semibold text-gray-700">
                                {{ $item->product_name }}
                            </td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->category_name }}</td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->brand_name }}</td>
                            <td class="border border-gray-300 p-4 text-center">
                                <a href="{{ route('product.status', ['id' => $item->id]) }}" class="text-xl">
                                    @if ($item->status == 1)
                                        <i class="fa fa-toggle-on text-green-500 text-2xl"></i>
                                    @else
                                        <i class="fa fa-toggle-off text-gray-400 text-2xl"></i>
                                    @endif
                                </a>
                            </td>
                            <td class="border border-gray-300 p-4 text-center flex justify-center space-x-4">
                                <a href="{{ route('post.show', $item->id) }}" class="text-purple-500 hover:text-purple-700 transition text-xl" title="Xem chi tiết">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="{{ route('product.edit', ['product' => $item->id]) }}"
                                    class="text-xl text-blue-500 hover:text-blue-600 transition">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('product.delete', ['id' => $item->id]) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                                    @csrf
                                    @method('DELETE') 
                                    <button type="submit" class="text-xl text-red-500 hover:text-red-600 transition">
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="border border-gray-300 p-4 text-center font-mono text-gray-600">
                                {{ $item->id }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-blue-300 rounded-lg p-4">
                <table>
                    <div> {{ $list->links() }}</div>
                </table>
            </div>
        </div>
    </div>
</x-layout-admin>