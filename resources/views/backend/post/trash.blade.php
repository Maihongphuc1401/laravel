<x-layout-admin>
    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="flex justify-between mb-5">
            <h2 class="text-3xl font-semibold text-red-600">Thùng Rác Bài Viết</h2>
            <a href="{{ route('post.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                <i class="fa fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-red-50 text-gray-700 text-center">
                    <tr>
                        <th class="p-4 border">Tiêu đề</th>
                        <th class="p-4 border">Chủ đề</th>
                        <th class="p-4 border">Loại</th>
                        <th class="p-4 border">Người tạo</th>
                        <th class="p-4 border">Ngày xóa</th>
                        <th class="p-4 border">Chức năng</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-center bg-white">
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border">{{ $item->title }}</td>
                            <td class="p-3 border">{{ $item->topic->name ?? 'Chưa gán chủ đề' }}</td>
                            <td class="p-3 border">{{ $item->type }}</td>
                            <td class="p-3 border">{{ $item->created_by }}</td>
                            <td class="p-3 border">{{ $item->deleted_at }}</td>
                            <td class="p-3 border flex justify-center space-x-2">
                                <form action="{{ route('post.restore', ['post' => $item->id]) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục thương hiệu này?');">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="text-xl text-green-500 hover:text-green-600 transition">
                                        <i class="fa fa-undo"></i> Khôi phục
                                    </button>
                                </form>

                                <!-- Xóa vĩnh viễn thương hiệu -->
                                <form action="{{ route('post.destroy', ['post' => $item->id]) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn thương hiệu này?');">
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

            <div class="p-4 border-t bg-red-50">
                {{ $list->links() }}
            </div>
        </div>
    </div>
</x-layout-admin>
