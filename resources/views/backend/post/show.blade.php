<x-layout-admin>
    <div class="content-wrapper">
        <div class="border border-blue-100 mb-4 rounded-lg p-4">
            <h2 class="text-2xl font-bold text-blue-600 mb-2">Chi Tiết Bài Viết</h2>
            <a href="{{ route('post.index') }}" class="text-blue-500 hover:underline">
                ← Quay lại danh sách
            </a>
        </div>

        <div class="border border-blue-100 rounded-lg p-6 bg-white shadow space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="font-semibold text-gray-700">Tiêu đề:</label>
                    <div class="p-2 border rounded bg-gray-50">{{ $post->title }}</div>
                </div>

                <div>
                    <label class="font-semibold text-gray-700">Slug:</label>
                    <div class="p-2 border rounded bg-gray-50">{{ $post->slug }}</div>
                </div>

                <div>
                    <label class="font-semibold text-gray-700">Chủ đề:</label>
                    <div class="p-2 border rounded bg-gray-50">{{ $post->topic->name ?? 'Không có' }}</div>
                </div>

                <div>
                    <label class="font-semibold text-gray-700">Trạng thái:</label>
                    <div class="p-2 border rounded bg-gray-50">
                        @if ($post->status == 1)
                            <span class="text-green-600 font-semibold">Hiển thị</span>
                        @else
                            <span class="text-gray-500 font-semibold">Ẩn</span>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Mô tả:</label>
                <div class="p-2 border rounded bg-gray-50">{{ $post->description }}</div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Nội dung:</label>
                <div class="p-2 border rounded bg-gray-50 prose max-w-none">
                    {!! $post->content !!}
                </div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Ảnh đại diện:</label>
                @if ($post->thumbnail)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-64 h-64 object-cover rounded shadow">
                    </div>
                @else
                    <div class="p-2 border rounded bg-gray-50 text-gray-400 italic">Không có ảnh</div>
                @endif
            </div>

            <div class="pt-4">
                <a href="{{ route('post.edit', $post->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                    <i class="fa fa-edit"></i> Chỉnh sửa
                </a>
                <a href="{{ route('post.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 ml-2">
                    Quay lại
                </a>
            </div>
        </div>
    </div>
</x-layout-admin>
