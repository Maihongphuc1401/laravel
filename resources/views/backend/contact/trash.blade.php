<x-layout-admin>
    <div class="content-wrapper p-6 bg-gray-100 min-h-screen w-full">
        <!-- Header -->
        <div class="border border-blue-100 mb-3 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-blue-600">THÙNG RÁC - LIÊN HỆ</h2>
                <a href="{{ route('contact.index') }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600">
                    <i class="fa fa-arrow-left mr-1"></i> Quay lại danh sách
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="border border-blue-300 rounded-lg shadow-md overflow-hidden bg-white w-full">
            <table class="w-full border-collapse table-auto">
                <thead class="bg-blue-50 text-gray-700">
                    <tr>
                        <th class="border border-gray-300 p-4 text-center">Tên liên hệ</th>
                        <th class="border border-gray-300 p-4 text-center">Email</th>
                        <th class="border border-gray-300 p-4 text-center">Số điện thoại</th>
                        <th class="border border-gray-300 p-4 text-center">Chức năng</th>
                        <th class="border border-gray-300 p-4 text-center">ID</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($trashed as $item)
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border border-gray-300 p-4 text-center">{{ $item->name }}</td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->email }}</td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->phone }}</td>
                            <td class="border border-gray-300 p-4 text-center space-x-2">
                                <a href="{{ route('contact.restore', ['id' => $item->id]) }}"
                                    class="text-xl text-green-500 hover:text-green-600" title="Khôi phục">
                                    <i class="fa fa-undo"></i>
                                </a>
                                <form action="{{ route('contact.forceDelete', ['id' => $item->id]) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn liên hệ này không?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xl text-red-500 hover:text-red-600"
                                        title="Xóa vĩnh viễn">
                                        <i class="fa fa-trash"></i>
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

            <!-- Pagination -->
            <div class="border-t border-blue-300 p-4">
                <div class="flex justify-center">
                    {{ $trashed->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>
