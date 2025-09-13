<x-layout-admin>
    <div class="content-wrapper">
        <div class="border border-blue-100 mb-3 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-blue-600">Quản lý Bài Viết</h2>
                <div class="space-x-2">
                    <a href="{{ route('post.create') }}" class="bg-green-500 text-white px-3 py-2 rounded-xl">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                    
                </div>
                <div class="space-x-2">
                    <a href="{{ route('post.trash')}}"
                    class="bg-red-500 px-5 py-2 rounded-xl text-white flex items-center shadow-md hover:bg-red-600 transition">
                    <i class="fa fa-trash mr-2"></i> Thùng rác
                </a>
                    
                </div>

            </div>
        </div>

        <div class="border border-blue-100 rounded-lg p-4 bg-white shadow">
            <table class="border-collapse border border-gray-300 w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 p-2 text-center">ID</th>
                        <th class="border border-gray-300 p-2">Tiêu đề</th>
                        <th class="border border-gray-300 p-2">Slug</th>
                        <th class="border border-gray-300 p-2">Chủ đề</th>
                        <th class="border border-gray-300 p-2 text-center">Ảnh</th>
                        <th class="border border-gray-300 p-2">Mô tả</th>
                        <th class="border border-gray-300 p-2 text-center">Trạng thái</th>
                        <th class="border border-gray-300 p-2 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 p-2 text-center">{{ $item->id }}</td>
                        <td class="border border-gray-300 p-2">{{ $item->title }}</td>
                        <td class="border border-gray-300 p-2">{{ $item->slug }}</td>
                        <td class="border border-gray-300 p-2">{{ $item->topic->name ?? 'Không có' }}</td>
                        <td class="border border-gray-300 p-2 text-center">
                            @if ($item->thumbnail)
                                <img src="{{ asset('assets/images/posts/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="w-16 h-16 object-cover mx-auto rounded">
                            @else
                                <span class="text-gray-400 italic">Không có</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 p-2">{{ Str::limit($item->description, 50) }}</td>
                        <td class="border border-gray-300 p-4 text-center">
                            <a href="{{ route('post.status', $item->id) }}" class="text-xl">
                                @if ($item->status == 1)
                                    <i class="fa fa-toggle-on text-green-500 text-2xl"></i>
                                @else
                                    <i class="fa fa-toggle-off text-gray-400 text-2xl"></i>
                                @endif
                            </a>
                        </td>
                        <td class="border border-gray-300 p-2 text-center space-x-1">
                            <a href="{{ route('post.show', $item->id) }}" class="text-purple-500 hover:text-purple-700 transition text-xl" title="Xem chi tiết">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('post.edit', $item->id) }}" class="text-blue-500 hover:text-blue-700 transition text-xl">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('post.delete', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa mềm bài viết này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 transition text-xl">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-4 text-gray-500">Không có bài viết nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="border-t border-green-300 rounded-lg p-4">
                {{ $list->links() }}
            </div>
        </div>
    </div>
</x-layout-admin>
