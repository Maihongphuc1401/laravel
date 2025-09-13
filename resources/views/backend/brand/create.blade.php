<x-layout-admin>
    <form action="{{ route('brand.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">Thêm Thương Hiệu</h2>

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên thương hiệu -->
                <div>
                    <label class="block font-medium">Tên thương hiệu</label>
                    <input value="{{ old('name') }}" id="name" type="text" name="name" class="w-full p-2 border rounded" placeholder="Nhập tên thương hiệu" required>
                    @if ($errors->has('name'))
                        <div class="text-red-500">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <!-- Slug -->
                <div>
                    <label class="block font-medium">Slug</label>
                    <input value="{{ old('slug') }}" id="slug" type="text" name="slug" class="w-full p-2 border rounded" placeholder="Nhập slug (nếu không nhập sẽ tự tạo)">
                    @if ($errors->has('slug'))
                        <div class="text-red-500">{{ $errors->first('slug') }}</div>
                    @endif
                </div>

                <!-- Ảnh thương hiệu -->
                <div>
                    <label class="block font-medium">Hình ảnh</label>
                    <input type="file" name="image" class="w-full p-2 border rounded">
                </div>

                <!-- Sắp xếp (sort order) -->
                <div>
                    <label class="block font-medium">Thứ tự sắp xếp</label>
                    <input value="{{ old('sort_order', 1) }}" id="sort_order" type="number" name="sort_order" class="w-full p-2 border rounded">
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
                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Xuất bản</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Nháp</option>
                </select>
            </div>

            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('brand.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh sách</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Lưu</button>
            </div>
        </div>
    </form>
</x-layout-admin>
