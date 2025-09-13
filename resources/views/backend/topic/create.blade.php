<x-layout-admin>

    <form action="{{ route('topic.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">THÊM CHỦ ĐỀ</h2>

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên chủ đề -->
                <div>
                    <label class="block font-medium">Tên chủ đề</label>
                    <input value="{{ old('name') }}" id="name" type="text" name="name"
                        class="w-full p-2 border rounded" placeholder="Nhập tên chủ đề" required>
                    @if ($errors->has('name'))
                        <div class="text-red-500">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <!-- Slug -->
                <div>
                    <label class="block font-medium">Slug</label>
                    <input value="{{ old('slug') }}" id="slug" type="text" name="slug"
                        class="w-full p-2 border rounded" placeholder="Slug tự động hoặc nhập" required>
                    @if ($errors->has('slug'))
                        <div class="text-red-500">{{ $errors->first('slug') }}</div>
                    @endif
                </div>

            </div>

            <!-- Mô tả -->
            <div class="mt-4">
                <label class="block font-medium">Mô tả</label>
                <textarea id="description" name="description" class="w-full p-2 border rounded" rows="4">{{ old('description') }}</textarea>
                @if ($errors->has('description'))
                    <div class="text-red-500">{{ $errors->first('description') }}</div>
                @endif
            </div>

            <!-- Trạng thái -->
            <div class="mt-4">
                <label class="block font-medium">Trạng thái</label>
                <select id="status" name="status" class="w-full p-2 border rounded">
                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                    <option value="0" {{ old('status', 1) == 0 ? 'selected' : '' }}>Vô hiệu</option>
                </select>
                @if ($errors->has('status'))
                    <div class="text-red-500">{{ $errors->first('status') }}</div>
                @endif
            </div>


            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('topic.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh
                    sách</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Lưu</button>
            </div>
        </div>
    </form>

    <script>
        // Lắng nghe sự kiện khi người dùng nhập tên chủ đề
        document.getElementById('name').addEventListener('input', function() {
            var name = this.value;

            // Thay thế 'đ' thành 'd' trước khi xử lý
            var slug = name.toLowerCase() // Chuyển thành chữ thường
                .replace(/[đ]/g, 'd') // Thay thế 'đ' thành 'd'
                .trim() // Xóa khoảng trắng đầu/cuối
                .replace(/[^a-z0-9\s-]/g, '') // Xóa ký tự không hợp lệ
                .replace(/\s+/g, '-') // Thay thế khoảng trắng thành dấu gạch ngang
                .replace(/-+/g, '-'); // Thay thế nhiều dấu gạch ngang liên tiếp thành 1 dấu

            document.getElementById('slug').value = slug; // Gán giá trị slug vào trường slug
        });
    </script>

</x-layout-admin>
