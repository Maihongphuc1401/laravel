<x-layout-admin>
    <div class="content-wrapper p-6 bg-gray-100 min-h-screen">
        <!-- Header -->
        <div class="border border-green-300 mb-5 rounded-lg p-5 shadow-md bg-white flex justify-between items-center">
            <h2 class="text-3xl font-semibold text-green-600">Danh sách danh mục</h2>
            <a href="{{ route('category.create') }}"
               class="bg-green-500 px-5 py-2 rounded-xl text-white flex items-center shadow-md hover:bg-green-600 transition">
                <i class="fa fa-plus mr-2"></i> Thêm danh mục
            </a>
            <a href="{{ route('category.trash')}}"
            class="bg-red-500 px-5 py-2 rounded-xl text-white flex items-center shadow-md hover:bg-red-600 transition">
            <i class="fa fa-trash mr-2"></i> Thùng rác
        </a>
        </div>

        <!-- Table -->
        <div class="border border-green-300 rounded-lg shadow-md overflow-hidden bg-white">
            <table class="w-full border-collapse">
                <thead class="bg-green-50 text-gray-700">
                    <tr>
                        <th class="border border-gray-300 p-4 text-center">Hình ảnh</th>
                        <th class="border border-gray-300 p-4 text-center">Tên danh mục</th>
                        <th class="border border-gray-300 p-4 text-center">Slug</th>
                        <th class="border border-gray-300 p-4 text-center">Danh mục cha</th>
                        <th class="border border-gray-300 p-4 text-center">Trạng thái</th>
                        <th class="border border-gray-300 p-4 text-center">Chức năng</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border border-gray-300 p-4 text-center">
                                @if ($item->image)
                                    <img src="{{ asset('assets/images/categories/' . $item->image) }}"
                                         class="w-16 h-16 object-cover rounded-md shadow">
                                @else
                                    <span class="text-gray-400 italic">Không có ảnh</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 p-4 text-center font-semibold text-gray-700">
                                {{ $item->name }}
                            </td>
                            <td class="border border-gray-300 p-4 text-center text-sm text-gray-600">
                                {{ $item->slug }}
                            </td>
                            <td class="border border-gray-300 p-4 text-center">
                                {{ $item->parent_id ?? 'Không' }}
                            </td>
                            <td class="border border-gray-300 p-4 text-center">
                                <a href="{{ route('category.status', ['category' => $item->id]) }}" class="text-xl">
                                    @if ($item->status == 1)
                                        <i class="fa fa-toggle-on text-green-500 text-2xl"></i>
                                    @else
                                        <i class="fa fa-toggle-off text-gray-400 text-2xl"></i>
                                    @endif
                                </a>
                            </td>
                            <td class="border border-gray-300 p-4 text-center space-x-2">
                                <a href="{{ route('post.show', $item->id) }}" class="text-purple-500 hover:text-purple-700 transition text-xl" title="Xem chi tiết">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="{{ route('category.edit', ['category' => $item->id]) }}"
                                   class="text-blue-500 hover:text-blue-700 transition text-xl">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form action="{{ route('category.delete', ['category' => $item->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa mềm danh mục này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 transition text-xl">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="border-t border-green-300 rounded-lg p-4">
                {{ $list->links() }}
            </div>
        </div>
    </div>
</x-layout-admin>
