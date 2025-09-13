<x-layout-admin>

    <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">Thêm Sản Phẩm</h2>
           

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên sản phẩm -->
                <div class="mb-4">
                    <label class="block mb-1 font-medium">Tên danh mục</label>
                    <input type="text" name="name" class="w-full border border-gray-300 rounded p-2" required>
                </div>
        
                <!-- Hình ảnh -->
                <div>
                    <label class="block font-medium">Hình ảnh</label>
                    <input type="file" name="image" class="w-full p-2 border rounded">
                </div>
        
                <!-- Danh mục cha -->
                <div class="mb-4">
                    <label class="block mb-1 font-medium">Danh mục cha (nếu có)</label>
                    <select name="parent_id" class="w-full border border-gray-300 rounded p-2">
                        <option value="">-- Không có --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
        
                <!-- Mô tả -->
                <div class="mb-4">
                    <label class="block mb-1 font-medium">Mô tả</label>
                    <textarea name="description" rows="3" class="w-full border border-gray-300 rounded p-2"></textarea>
                </div>
        
                <!-- Trạng thái -->
                <div class="mb-4">
                    <label class="block mb-1 font-medium">Trạng thái</label>
                    <select name="status" class="w-full border border-gray-300 rounded p-2">
                        <option value="1">Hiển thị</option>
                        <option value="0">Ẩn</option>
                    </select>
                </div>
        
                <!-- Nút submit -->
                <div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded">
                        Thêm danh mục
                    </button>
                </div>
            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('category.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh
                    sách</a>
            </div>
        </div>
    </form>
</x-layout-admin>