<x-layout-admin>
    <div class="content-wrapper p-6 bg-gray-100 min-h-screen">
        <!-- Header -->
        <div class="border border-blue-100 mb-3 rounded-lg p-2">
            <div class="flex item-center justify-between">
                <div class="text-xl font-bold text-blue-600">
                    <h2>THÙNG RÁC - BANNER</h2>
                </div>
                <div class="text-right">
                    <a href="{{ route('banner.index') }}" class="bg-blue-500 text-white p-2 rounded-xl mx-1">
                        <i class="fa fa-arrow-left"></i>
                        Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="border border-blue-300 rounded-lg shadow-md overflow-hidden bg-white">
            <table class="w-full border-collapse">
                <thead class="bg-blue-50 text-gray-700">
                    <tr>
                        <th class="border border-gray-300 p-4 text-center">Hình ảnh</th>
                        <th class="border border-gray-300 p-4 text-center">Banner</th>
                        <th class="border border-gray-300 p-4 text-center">Chức năng</th>
                        <th class="border border-gray-300 p-4 text-center">ID</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($trashed as $item)
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border border-gray-300 p-4 flex items-center justify-center text-center">
                                <img src="{{ asset('storage/' . $item->image) }}"
                                    class="w-16 h-16 object-cover rounded-md shadow">
                            </td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->name }}</td>
                            <td class="border border-gray-300 p-4 text-center">
                              <form action="{{ route('banner.restore', ['banner' => $item->id]) }}" method="POST" class="inline-block">
    @csrf
    <button type="submit" class="text-xl text-green-500 hover:text-green-600">
        <i class="fa fa-undo"></i>
    </button>
</form>



                                <form action="{{ route('banner.forceDelete', ['banner' => $item->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn banner này không?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-xl text-red-500 hover:text-red-600">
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
            <!-- Phân trang thùng rác -->
            <div class="border-t border-blue-300 rounded-lg p-4">
                <div>{{ $trashed->links() }}</div>
            </div>
        </div>
    </div>
</x-layout-admin>