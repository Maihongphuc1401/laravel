<x-layout-admin>
    <div class="content-wrapper p-6 bg-gray-100 min-h-screen">
        <!-- Header -->
        <div class="border border-blue-100 mb-3 rounded-lg p-2">
            <div class="flex items-center justify-between">
                <div class="text-xl font-bold text-blue-600">
                    <h2>BIỂU NGỮ - BANNER</h2>
                </div>
                <div class="text-right">
                    <a href="{{ route('banner.create') }}" class="bg-green-500 text-white p-2 rounded-xl mx-1">
                        <i class="fa fa-plus"></i> THÊM
                    </a>
                    <a href="{{ route('banner.trash') }}" class="bg-red-500 text-white p-2 rounded-xl mx-1">
                        <i class="fa fa-trash"></i> THÙNG RÁC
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
                        <th class="border border-gray-300 p-4 text-center">Biểu ngữ</th>
                        <th class="border border-gray-300 p-4 text-center">Trạng thái</th>
                        <th class="border border-gray-300 p-4 text-center">Chức năng</th>
                        <th class="border border-gray-300 p-4 text-center">ID</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border border-gray-300 p-4 flex items-center justify-center text-center">
                                <img src="{{ asset('assets/images/banner/' . $item->image) }}"
                                    class="w-16 h-16 object-cover rounded-md shadow">
                            </td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->name }}</td>
                            <td class="border border-gray-300 p-4 text-center">
                                <a href="{{ route('banner.status', ['banner' => $item->id]) }}" class="text-xl">
                                    @if ($item->status == 1)
                                        <i class="fa fa-toggle-on text-green-500 text-2xl"></i>
                                    @else
                                        <i class="fa fa-toggle-off text-gray-400 text-2xl"></i>
                                    @endif
                                </a>
                            </td>
                            <td class="border border-gray-300 p-4 text-center">
                                <div class="flex items-center justify-center space-x-4 h-full">
<a href="{{ route('banner.edit', ['banner' => $item->id]) }}"
                                        class="text-xl text-blue-500 hover:text-blue-600 transition">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('banner.destroy', ['banner' => $item->id]) }}" method="POST"
                                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa banner này không?');"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-xl text-red-500 hover:text-red-600 transition">
                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="border border-gray-300 p-4 text-center font-mono text-gray-600">
                                {{ $item->id }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-blue-300 rounded-lg p-4">
                <div>{{ $list->links() }}</div>
            </div>
        </div>
    </div>
</x-layout-admin>
