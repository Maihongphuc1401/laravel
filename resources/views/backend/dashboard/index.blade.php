
<x-layout-admin>
    <div class="content-wrapper">
        <!-- Tiêu đề -->
        <div class="border border-blue-100 mb-3 rounded-lg p-4 bg-white shadow">
            <h2 class="text-xl font-bold text-blue-600">Bảng điều khiển</h2>
        </div>

        <!-- Thống kê tổng quan -->
        <div class="grid grid-cols-4 gap-4">
            <!-- Sản phẩm -->
            <div class="bg-white p-4 shadow rounded-lg border border-gray-200 flex items-center">
                <i class="fa fa-box text-blue-500 text-3xl"></i>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold">Sản phẩm</h3>
                    <p class="text-gray-500">{{ $product_count }}</p>
                </div>
            </div>

            <!-- Đơn hàng -->
            <div class="bg-white p-4 shadow rounded-lg border border-gray-200 flex items-center">
                <i class="fa fa-shopping-cart text-green-500 text-3xl"></i>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold">Đơn hàng</h3>
                    <p class="text-gray-500">{{ $order_count }}</p>
                </div>
            </div>

            <!-- Người dùng -->
            <div class="bg-white p-4 shadow rounded-lg border border-gray-200 flex items-center">
                <i class="fa fa-users text-yellow-500 text-3xl"></i>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold">Người dùng</h3>
                    <p class="text-gray-500">{{ $user_count }}</p>
                </div>
            </div>

            <!-- Doanh thu -->
            <div class="bg-white p-4 shadow rounded-lg border border-gray-200 flex items-center">
                <i class="fa fa-dollar-sign text-red-500 text-3xl"></i>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold">Doanh thu</h3>
                    <p class="text-gray-500"></p>
                </div>
            </div>
        </div>

        <!-- Biểu đồ doanh thu -->
        <div class="mt-6 bg-white p-4 shadow rounded-lg border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-700">Biểu đồ doanh thu</h3>
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Script biểu đồ -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        var ctx = document.getElementById('revenueChart').getContext('2d');
        var revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chart_labels),
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: @json($chart_data),
                    borderColor: 'rgb(75, 192, 192)',
                    borderWidth: 2,
                    fill: false
                }]
            }
        });
    </script>
</x-layout-admin>
