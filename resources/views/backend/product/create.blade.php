<x-layout-admin>

    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">Thêm Sản Phẩm</h2>
           

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên sản phẩm -->
                <div>
                    <label class="block font-medium">Tên sản phẩm</label>

                    <input value="{{ old('name') }}" id="name" type="text" name="name" class="w-full p-2 border rounded"
                        placeholder="Nhập tên sản phẩm" required>
                    @if ($errors->has('name'))
                        <div class="text-red-500">{{$errors->first('name')}}</div>
                    @endif
                </div>

                <!-- Danh mục -->
                <div>
                    <label class="block font-medium">Danh mục</label>
                    <select id="category_id" name="category_id" class="w-full p-2 border rounded">
                        <option>Chọn danh mục</option>
                        @foreach($category as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Thương hiệu -->
                <div>
                    <label class="block font-medium">Thương hiệu</label>
                    <select id="brand_id" name="brand_id" class="w-full p-2 border rounded">
                        <option>Chọn thương hiệu</option>
                        @foreach($brand as $br)
                            <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Ảnh sản phẩm -->
                <div>
                    <label class="block font-medium">Hình ảnh</label>
                    <input type="file" name="thumbnail" class="w-full p-2 border rounded">
                </div>
            </div>

            <!-- Mô tả -->
            <div class="mt-4">
                <label class="block font-medium">Mô tả</label>
                <textarea id="description" name="description" class="w-full p-2 border rounded" rows="4"></textarea>
            </div>
            <div class="mt-4">
                <label class="block font-medium">chi tiết</label>
                <textarea id="detail" name="detail" class="w-full p-2 border rounded" rows="4"></textarea>
                @if ($errors->has('detail'))
                <div class="text-red-500">{{$errors->first('detail')}}</div>
            @endif
            </div>

            <div class="grid grid-cols-3 gap-6 mt-4">
                <!-- Giá bán -->
                <div>
                    <label class="block font-medium">Giá bán</label>
                    <input type="number" id="price_root" name="price_root" class="w-full p-2 border rounded" required>
                </div>

                <!-- Giá khuyến mãi -->
                <div>
                    <label class="block font-medium">Giá khuyến mãi</label>
                    <input type="number" id="price_sale" name="price_sale" class="w-full p-2 border rounded">
                </div>

                <!-- Số lượng -->
                <div>
                    <label class="block font-medium">Số lượng</label>
                    <input type="number" id="qty" name="qty" class="w-full p-2 border rounded" value="1">
                </div>
            </div>

            <!-- Trạng thái -->
            <div class="mt-4">
                <label class="block font-medium">Trạng thái</label>
                <select id="status" name="status" class="w-full p-2 border rounded">
                    <option value="1">Xuất bản</option>
                    <option value="0">Nháp</option>
                </select>
            </div>

            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('product.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh
                    sách</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Lưu</button>
            </div>
        </div>
    </form>
</x-layout-admin>