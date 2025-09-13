<x-layout-admin>

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">Cập Nhật Sản Phẩm</h2>

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên sản phẩm -->
                <div>
                    <label class="block font-medium">Tên sản phẩm</label>
                    <input value="{{ old('name', $product->name) }}" type="text" name="name" class="w-full p-2 border rounded" required>
                    @error('name')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Danh mục -->
                <div>
                    <label class="block font-medium">Danh mục</label>
                    <select name="category_id" class="w-full p-2 border rounded">
                        <option>Chọn danh mục</option>
                        @foreach($category as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Thương hiệu -->
                <div>
                    <label class="block font-medium">Thương hiệu</label>
                    <select name="brand_id" class="w-full p-2 border rounded">
                        <option>Chọn thương hiệu</option>
                        @foreach($brand as $br)
                            <option value="{{ $br->id }}" {{ $product->brand_id == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Ảnh sản phẩm -->
                <div>
                    <label class="block font-medium">Hình ảnh hiện tại</label>
                    <img src="{{ asset('assets/images/products/' . $product->thumbnail) }}" alt="Ảnh sản phẩm" class="h-20">
                    <input type="file" name="thumbnail" class="w-full p-2 border rounded mt-2">
                </div>
            </div>

            <!-- Mô tả -->
            <div class="mt-4">
                <label class="block font-medium">Mô tả</label>
                <textarea name="description" class="w-full p-2 border rounded" rows="4">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Chi tiết -->
            <div class="mt-4">
                <label class="block font-medium">Chi tiết</label>
                <textarea name="detail" class="w-full p-2 border rounded" rows="4">{{ old('detail', $product->detail) }}</textarea>
                @error('detail')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid grid-cols-3 gap-6 mt-4">
                <!-- Giá bán -->
                <div>
                    <label class="block font-medium">Giá bán</label>
                    <input type="number" name="price_root" value="{{ old('price_root', $product->price_root) }}" class="w-full p-2 border rounded" required>
                </div>

                <!-- Giá khuyến mãi -->
                <div>
                    <label class="block font-medium">Giá khuyến mãi</label>
                    <input type="number" name="price_sale" value="{{ old('price_sale', $product->price_sale) }}" class="w-full p-2 border rounded">
                </div>

                <!-- Số lượng -->
                <div>
                    <label class="block font-medium">Số lượng</label>
                    <input type="number" name="qty" value="{{ old('qty', $product->qty) }}" class="w-full p-2 border rounded">
                </div>
            </div>

            <!-- Trạng thái -->
            <div class="mt-4">
                <label class="block font-medium">Trạng thái</label>
                <select name="status" class="w-full p-2 border rounded">
                    <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Xuất bản</option>
                    <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Nháp</option>
                </select>
            </div>

            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('product.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh sách</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Cập nhật</button>
            </div>
        </div>
    </form>
</x-layout-admin>
