<x-layout-admin>

    <form action="{{ route('banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="container mx-auto p-6 bg-white shadow rounded-lg">
            <h2 class="text-xl font-bold mb-4">CHỈNH SỬA BANNER</h2>

            <div class="grid grid-cols-2 gap-6">
                <!-- Tên banner -->
                <div>
                    <label class="block font-medium">Tên banner</label>
                    <input value="{{ old('name', $banner->name) }}" id="name" type="text" name="name"
                        class="w-full p-2 border rounded" placeholder="Nhập tên banner" required>
                    @if ($errors->has('name'))
                        <div class="text-red-500">{{ $errors->first('name') }}</div>
                    @endif
                </div>


                <!-- Ảnh banner -->
                <div>
                    <label class="block font-medium">Hình ảnh</label>
                    <input type="file" name="image" class="w-full p-2 border rounded">
                    @if ($banner->image)
                        <div class="mt-2">
                            <img src="{{ asset('assets/images/banner/' . $banner->image) }}" alt="Image"
                                class="w-32 h-32 object-cover">
                        </div>
                    @endif
                </div>
            </div>

            <!-- Mô tả -->
            <div class="mt-4">
                <label class="block font-medium">Mô tả</label>
                <textarea id="description" name="description" class="w-full p-2 border rounded" rows="4">{{ old('description', $banner->description) }}</textarea>
                @if ($errors->has('description'))
                    <div class="text-red-500">{{ $errors->first('description') }}</div>
                @endif
            </div>

            <!-- Trạng thái -->
            <div class="mt-4">
                <label class="block font-medium">Trạng thái</label>
                <select id="status" name="status" class="w-full p-2 border rounded">
                    <option value="1" {{ old('status', $banner->status) == 1 ? 'selected' : '' }}>Kích hoạt
                    </option>
                    <option value="0" {{ old('status', $banner->status) == 0 ? 'selected' : '' }}>Vô hiệu</option>
                </select>
                @if ($errors->has('status'))
                    <div class="text-red-500">{{ $errors->first('status') }}</div>
                @endif
            </div>

            <!-- Nút lưu -->
            <div class="mt-6 flex justify-end">
                <a href="{{ route('banner.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded mr-2">Về danh
                    sách</a>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Cập nhật</button>
            </div>
        </div>
    </form>


</x-layout-admin>
