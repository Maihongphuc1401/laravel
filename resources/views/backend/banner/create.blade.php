<x-layout-admin>
    <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">THÊM BANNER</h2>

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên banner -->
                <div>
                    <label class="block font-medium">Tên banner</label>
                    <input value="{{ old('name') }}" id="name" type="text" name="name"
                        class="w-full p-2 border rounded" placeholder="Nhập tên banner" required>
                    @error('name')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Ảnh banner -->
                <div>
                    <label class="block font-medium">Hình ảnh</label>
                    <input type="file" name="image" class="w-full p-2 border rounded" accept="image/*">
                    @error('image')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Mô tả -->
            <div class="mt-4">
                <label class="block font-medium">Mô tả</label>
                <textarea id="description" name="description" class="w-full p-2 border rounded" rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <!-- Trạng thái -->
            <div class="mt-4">
                <label class="block font-medium">Trạng thái</label>
                <select id="status" name="status" class="w-full p-2 border rounded">
                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                    <option value="0" {{ old('status', 0) == 0 ? 'selected' : '' }}>Vô hiệu</option>
                </select>
                @error('status')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('banner.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh sách</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Lưu</button>
            </div>
        </div>
    </form>
</x-layout-admin>
