<x-layout-admin>

    <form action="{{ route('topic.update', $topic->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">CHỈNH SỬA CHỦ ĐỀ</h2>

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên chủ đề -->
                <div>
                    <label class="block font-medium">Tên chủ đề</label>
                    <input value="{{ old('name', $topic->name) }}" id="name" type="text" name="name"
                        class="w-full p-2 border rounded" placeholder="Nhập tên chủ đề" required>
                    @if ($errors->has('name'))
                        <div class="text-red-500">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <!-- Slug -->
                <div>
                    <label class="block font-medium">Slug</label>
                    <input value="{{ old('slug', $topic->slug) }}" id="slug" type="text" name="slug"
                        class="w-full p-2 border rounded" placeholder="Slug tự động hoặc nhập" required>
                    @if ($errors->has('slug'))
                        <div class="text-red-500">{{ $errors->first('slug') }}</div>
                    @endif
                </div>

            </div>

            <!-- Mô tả -->
            <div class="mt-4">
                <label class="block font-medium">Mô tả</label>
                <textarea id="description" name="description" class="w-full p-2 border rounded" rows="4">{{ old('description', $topic->description) }}</textarea>
                @if ($errors->has('description'))
                    <div class="text-red-500">{{ $errors->first('description') }}</div>
                @endif
            </div>

            <!-- Trạng thái -->
            <div class="mt-4">
                <label class="block font-medium">Trạng thái</label>
                <select id="status" name="status" class="w-full p-2 border rounded">
                    <option value="1" {{ old('status', $topic->status) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                    <option value="0" {{ old('status', $topic->status) == 0 ? 'selected' : '' }}>Vô hiệu</option>
                </select>
                @if ($errors->has('status'))
                    <div class="text-red-500">{{ $errors->first('status') }}</div>
                @endif
            </div>

            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('topic.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh
                    sách</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Cập nhật</button>
            </div>
        </div>
    </form>

    <!-- Javascript tự động cập nhật slug -->
    <script>
        function toSlug(str) {
            return str.toLowerCase()
                .normalize('NFD') // Chuyển thành unicode tổ hợp
                .replace(/[\u0300-\u036f]/g, '') // Xóa các dấu
                .replace(/[^a-z0-9\s-]/g, '') // Chỉ lấy chữ thường, số, khoảng trắng, dấu -
                .replace(/[đ]/g, 'd') // Thay thế 'đ' thành 'd'
                .trim()
                .replace(/\s+/g, '-') // Đổi khoảng trắng thành -
                .replace(/-+/g, '-'); // Gộp nhiều dấu - thành 1
        }


        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        nameInput.addEventListener('input', function() {
            slugInput.value = toSlug(this.value);
        });
    </script>

</x-layout-admin>
