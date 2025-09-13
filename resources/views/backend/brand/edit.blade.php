<x-layout-admin>
    <form action="{{ route('brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Để thay đổi dữ liệu -->
        <div class="container mx-auto p-6 bg-white shadow-lg rounded-lg">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Sửa Danh Mục</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tên danh mục -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Tên thương hiệu</label>
                    <input type="text" name="name" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('name', $brand->name) }}" required>
                </div>

                <!-- Hình ảnh -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Hình ảnh</label>
                    <input type="file" name="image" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <!-- Nếu có hình ảnh cũ, hiển thị -->
                    @if($brand->image)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $brand->image) }}"  class="w-32 h-32 object-cover rounded-lg shadow-md">
                        </div>
                    @endif
                    </div>

                <!-- Mô tả -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Mô tả</label>
                    <textarea name="description" rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $brand->description) }}</textarea>
                </div>

                <!-- Trạng thái -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Trạng thái</label>
                    <select name="status" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ $brand->status == 1 ? 'selected' : '' }}>Hiển thị</option>
                        <option value="0" {{ $brand->status == 0 ? 'selected' : '' }}>Ẩn</option>
                    </select>
                </div>

                <!-- Nút submit -->
                <div class="col-span-1 md:col-span-2 flex justify-end mt-6">
                    <button type="submit" class="px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Cập nhật danh mục
                    </button>
                </div>
            </div>

            <!-- Nút quay lại danh sách -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('brand.index') }}" class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Về danh sách
                </a>
            </div>
        </div>
    </form>
</x-layout-admin>
