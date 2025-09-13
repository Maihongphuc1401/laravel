<x-layout-admin>
    <div class="content-wrapper">
        <div class="border border-blue-100 mb-3 rounded-lg p-2">
            <div class="flex items-center justify-between">
                <div class="text-xl font-bold text-blue-600">
                    <h2>Quản lý đơn hàng</h2>
                </div>
                <div class="text-right">
                    <a href="#" class="bg-green-500 text-white p-2 rounded-xl mx-1">
                        <i class="fa fa-plus"></i> THÊM
                    </a>
                    <a href="#" class="bg-red-500 text-white p-2 rounded-xl mx-1">
                        <i class="fa fa-trash"></i> THÙNG RÁC
                    </a>
                </div>
            </div>
        </div>
        
        <div class="border border-blue-100 rounded-lg p-2">
            <table class="border-collapse border border-gray-400 w-full text-sm">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-300 p-2">Mã đơn</th>
                        <th class="border border-gray-300 p-2">Khách hàng</th>
                        <th class="border border-gray-300 p-2">Tổng tiền</th>
                        <th class="border border-gray-300 p-2">Trạng thái</th>
                        <th class="border border-gray-300 p-2">Ngày đặt</th>
                        <th class="border border-gray-300 p-2 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-100">
                            <td class="border border-gray-300 p-2">{{$item->id}}</td>
                            <td class="border border-gray-300 p-2">{{$item->customer_name}}</td>
                            <td class="border border-gray-300 p-2">{{number_format($item->total_price, 0, ',', '.')}} đ</td>
                            <td class="border border-gray-300 p-2">
                                <span class="
                                    px-2 py-1 rounded-lg text-white
                                    {{$item->status == 'pending' ? 'bg-yellow-500' : ''}}
                                    {{$item->status == 'completed' ? 'bg-green-500' : ''}}
                                    {{$item->status == 'canceled' ? 'bg-red-500' : ''}}
                                ">
                                    {{$item->status}}
                                </span>
                            </td>
                            <td class="border border-gray-300 p-2">{{$item->created_at->format('d/m/Y')}}</td>
                            <td class="border border-gray-300 p-2 text-center">
                                <a href="{{route('order.show', $item->id)}}" class="text-blue-500 mx-1"><i class="fa fa-eye"></i></a>
                                <a href="{{route('order.edit', $item->id)}}" class="text-yellow-500 mx-1"><i class="fa fa-edit"></i></a>
                                <form action="{{route('order.destroy', $item->id)}}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 mx-1" onclick="return confirm('Bạn có chắc muốn xóa đơn hàng này?')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout-admin>
