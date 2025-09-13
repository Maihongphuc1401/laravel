<x-layout-admin>

    <form action="{{ route('contact.update', $contact->id) }}" method="POST"
        class="w-full px-8 py-6 bg-white shadow-md rounded-lg">
        @csrf
        @method('PUT')

        <h2 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-2">CHỈNH SỬA LIÊN HỆ</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tên liên hệ -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên liên hệ <span
                        class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $contact->name) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:border-blue-400"
                    placeholder="Nhập tên liên hệ">
                @error('name')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span
                        class="text-red-500">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $contact->email) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:border-blue-400"
                    placeholder="Nhập email">
                @error('email')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Số điện thoại -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại <span
                        class="text-red-500">*</span></label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone', $contact->phone) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:border-blue-400"
                    placeholder="Nhập số điện thoại">
                @error('phone')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Trạng thái -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <select id="status" name="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:border-blue-400">
                    <option value="1" {{ old('status', $contact->status) == 1 ? 'selected' : '' }}>Kích hoạt
                    </option>
                    <option value="0" {{ old('status', $contact->status) == 0 ? 'selected' : '' }}>Vô hiệu</option>
                </select>
                @error('status')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Mô tả -->
        <div class="mt-6">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
            <textarea id="title" name="title" rows="4"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:border-blue-400"
                placeholder="Nhập mô tả">{{ old('title', $contact->title) }}</textarea>
            @error('title')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nút hành động -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('contact.index') }}"
                class="inline-block px-5 py-2 text-sm font-medium text-white bg-gray-500 rounded hover:bg-gray-600 transition">
                Về danh sách
            </a>
            <button type="submit"
                class="inline-block px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                Cập nhật
            </button>
        </div>

    </form>

</x-layout-admin>
