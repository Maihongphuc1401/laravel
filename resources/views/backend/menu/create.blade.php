<x-layout-admin>
    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">THÊM MENU</h2>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block font-medium">Tên Menu</label>
                    <input value="{{ old('name') }}" id="name" type="text" name="name"
                        class="w-full p-2 border rounded" placeholder="Nhập tên Menu" required>
                    @error('name')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium">Link</label>
                    <input value="{{ old('link') }}" id="link" type="text" name="link"
                        class="w-full p-2 border rounded" placeholder="Link tự động hoặc nhập" required>
                    @error('link')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="block font-medium">Trạng thái</label>
                <select id="status" name="status" class="w-full p-2 border rounded">
                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                    <option value="0" {{ old('status', 1) == 0 ? 'selected' : '' }}>Vô hiệu</option>
                </select>
                @error('status')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-6 flex justify-end">
                <a href="{{ route('menu.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh sách</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Lưu</button>
            </div>
        </div>
    </form>

    <script>
        function toLink(str) {
            return str.toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[đ]/g, 'd')
                .replace(/[^a-z0-9\s-]/g, '')
                .trim().replace(/\s+/g, '-').replace(/-+/g, '-');
        }

        document.getElementById('name').addEventListener('input', function() {
            document.getElementById('link').value = toLink(this.value);
        });
    </script>
</x-layout-admin>
