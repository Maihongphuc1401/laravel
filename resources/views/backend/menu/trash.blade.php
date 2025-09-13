<x-layout-admin>
    <div class="content-wrapper p-6 bg-gray-100 min-h-screen">
        <div class="border border-blue-100 mb-3 rounded-lg p-2">
            <div class="flex item-center justify-between">
                <div class="text-xl font-bold text-blue-600">
                    <h2>THÙNG RÁC - MENU</h2>
                </div>
                <div class="text-right">
                    <a href="{{ route('menu.index') }}" class="bg-blue-500 text-white p-2 rounded-xl mx-1">
                        <i class="fa fa-arrow-left"></i> Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>

        <div class="border border-blue-300 rounded-lg shadow-md overflow-hidden bg-white">
            <table class="w-full border-collapse">
                <thead class="bg-blue-50 text-gray-700">
                    <tr>
                        <th class="border border-gray-300 p-4 text-center">ID</th>
                        <th class="border border-gray-300 p-4 text-center">Menu</th>
                        <th class="border border-gray-300 p-4 text-center">Chức năng</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($trashed as $item)
                        <tr class="hover:bg-gray-100 transition">
                            <td class="border border-gray-300 p-4 text-center font-mono text-gray-600">
                                {{ $item->id }}
                            </td>
                            <td class="border border-gray-300 p-4 text-center">{{ $item->name }}</td>
                            <td class="border border-gray-300 p-4 text-center">
<a href="#" onclick="event.preventDefault(); document.getElementById('restore-form-{{ $item->id }}').submit();"
   class="text-xl text-green-500 hover:text-green-600">
    <i class="fa fa-undo"></i>
</a>

<form id="restore-form-{{ $item->id }}" action="{{ route('menu.restore', ['id' => $item->id]) }}"
      method="POST" style="display: none;">
    @csrf
</form>

<form action="{{ route('menu.forceDelete', ['id' => $item->id]) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn menu này không?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xl text-red-500 hover:text-red-600">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="border-t border-blue-300 rounded-lg p-4">
                {{ $trashed->links() }}
            </div>
        </div>
    </div>
</x-layout-admin>
