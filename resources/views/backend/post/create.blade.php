<x-layout-admin>
    <div class="p-6 bg-gray-100 min-h-screen">
        <h2 class="text-3xl font-semibold text-blue-600 mb-5">Thêm Bài Viết</h2>
        <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Tiêu đề</label>
                    <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Slug</label>
                    <input type="text" name="slug" class="w-full border px-3 py-2 rounded">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Chủ đề</label>
                    <select name="topic_id" class="w-full border px-3 py-2 rounded" required>
                        <option value="">-- Chọn chủ đề --</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}">{{ $topic->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Loại</label>
                    <select name="type" class="w-full border px-3 py-2 rounded" required>
                        <option value="post">Post</option>
                        <option value="page">Page</option>
                    </select>
                </div>

                <div class="col-span-2">
                    <label class="block font-semibold mb-1">Mô tả ngắn</label>
                    <textarea name="description" class="w-full border px-3 py-2 rounded" rows="2"></textarea>
                </div>

                <div class="col-span-2">
                    <label class="block font-semibold mb-1">Chi tiết</label>
                    <textarea name="detail" class="w-full border px-3 py-2 rounded" rows="5"></textarea>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Ảnh đại diện</label>
                    <input type="file" name="thumbnail" class="w-full border px-3 py-2 rounded">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Trạng thái</label>
                    <select name="status" class="w-full border px-3 py-2 rounded">
                        <option value="1">Hiển thị</option>
                        <option value="0">Ẩn</option>
                    </select>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-green-500 text-white px-5 py-2 rounded hover:bg-green-600">Lưu</button>
                <a href="{{ route('post.index') }}" class="ml-3 text-gray-600 hover:underline">Quay lại</a>
            </div>
        </form>
    </div>
</x-layout-admin>
