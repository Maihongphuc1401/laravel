<x-layout-admin>
    <div class="p-6 bg-gray-100 min-h-screen">
        <h2 class="text-3xl font-semibold text-blue-600 mb-5">Chỉnh Sửa Bài Viết</h2>

        <form action="{{ route('post.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Tiêu đề</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" class="w-full border px-3 py-2 rounded">
                    @error('title')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-1">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="w-full border px-3 py-2 rounded">
                    @error('slug')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-1">Chủ đề</label>
                    <select name="topic_id" class="w-full border px-3 py-2 rounded">
                        @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}" {{ $post->topic_id == $topic->id ? 'selected' : '' }}>
                                {{ $topic->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('topic_id')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-1">Loại</label>
                    <select name="type" class="w-full border px-3 py-2 rounded">
                        <option value="post" {{ $post->type == 'post' ? 'selected' : '' }}>Post</option>
                        <option value="page" {{ $post->type == 'page' ? 'selected' : '' }}>Page</option>
                    </select>
                    @error('type')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-span-2">
                    <label class="block font-semibold mb-1">Mô tả ngắn</label>
                    <textarea name="description" class="w-full border px-3 py-2 rounded" rows="2">{{ old('description', $post->description) }}</textarea>
                    @error('description')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="col-span-2">
                    <label class="block font-semibold mb-1">Nội dung chi tiết</label>
<textarea name="detail" class="w-full border px-3 py-2 rounded" rows="5">{{ old('detail', $post->detail) }}</textarea>
                    @error('detail')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-1">Ảnh đại diện</label>
                    <input type="file" name="thumbnail" class="w-full border px-3 py-2 rounded">
                    @if ($post->thumbnail)
                        <img src="{{ asset('assets/images/posts/' . $post->thumbnail) }}" class="w-24 mt-2 rounded shadow">
                    @endif
                </div>

                <div>
                    <label class="block font-semibold mb-1">Trạng thái</label>
                    <select name="status" class="w-full border px-3 py-2 rounded">
                        <option value="1" {{ $post->status == 1 ? 'selected' : '' }}>Hiển thị</option>
                        <option value="0" {{ $post->status == 0 ? 'selected' : '' }}>Ẩn</option>
                    </select>
                    @error('status')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-500 text-white px-5 py-2 rounded hover:bg-blue-600">
                    <i class="fa fa-save"></i> Cập nhật
                </button>
                <a href="{{ route('post.index') }}" class="ml-3 text-gray-600 hover:underline">Quay lại</a>
            </div>
        </form>
    </div>
</x-layout-admin>
