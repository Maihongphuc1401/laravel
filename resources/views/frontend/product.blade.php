<x-layout-site>
    <x-slot:title>PRODUCTS</x-slot:title>
    <x-slot:header>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <!-- Thêm Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    </x-slot:header>

    <x-slot:footer>
        <script>
            $(document).ready(function() {
                function fetchProducts(page = 1) {
                    var category = $('#category').val();
                    var brand = $('#brand').val();

                    // alert('Category: ' + category + ' | Brand: ' + brand);
                    $.ajax({
                        url: "{{ route('site.product') }}" + "?page=" + page,
                        type: 'GET',
                        data: {
                            category: category,
                            brand: brand,
                            page: page
                        },
                        beforeSend: function() {
                            $('#product-list').html(
                                '<div class="text-center my-5">Đang tải sản phẩm...</div>');
                        },
                        success: function(response) {
                            $('#product-list').html(response);
                        },
                        error: function(xhr) {
                            $('#product-list').html(
                                '<div class="text-center my-5 text-danger">Không thể tải sản phẩm!</div>'
                            );
                        }
                    });
                }

                // Khi chọn danh mục hoặc thương hiệu
                $('#category, #brand').on('change', function() {
                    fetchProducts();
                });

                // Khi bấm nút phân trang
                $(document).on('click', '#pagination a', function(e) {
                    e.preventDefault();
                    var page = $(this).attr('href').split('page=')[1];
                    fetchProducts(page);
                });
            });
        </script>
    </x-slot:footer>

    <div class="container py-5">
        <div class="row">
            <!-- Filter Section -->
            <div class="col-12 mb-4">
                <div class="card p-4">
                    <h2 class="card-title">Lọc sản phẩm</h2>
                    <div class="d-flex gap-4">
                        <div class="flex-grow-1">
                            <select name="category" id="category" class="form-select">
                                <option value="">Danh mục</option>
                                @foreach ($category_list as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-grow-1">
                            <select name="brand" id="brand" class="form-select">
                                <option value="">Thương hiệu</option>
                                @foreach ($brand_list as $brand)
                                    <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="col-12">
                <div class="row" id="product-list">
                    @foreach ($product_list as $product_row)
                        <x-product-card :productrow="$product_row" />
                    @endforeach
                </div>
            </div>

            <!-- Pagination -->
            <div class="col-12 text-center mt-4">
                <div class="pagination justify-content-center">
                    {{ $product_list->links('pagination::bootstrap-5') }}
                </div>
            </div>
             
        </div>
    </div>

    <style>
        /* Cải thiện giao diện phân trang */
        .pagination {
            display: flex;
            justify-content: center;
            padding-left: 0;
            list-style: none;
        }

        .pagination .page-item {
            margin: 0 5px;
        }

        .pagination .page-link {
            border: 1px solid #ddd;
            border-radius: 50%;
            padding: 10px 15px;
            color: #007bff;
            transition: background-color 0.3s ease;
        }

        .pagination .page-link:hover {
            background-color: #007bff;
            color: white;
        }

        .pagination .active .page-link {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }

        .pagination .disabled .page-link {
            color: #6c757d;
            pointer-events: none;
        }

        /* Nếu muốn thay đổi kích thước các nút phân trang */
        .pagination-btn {
            width: 3rem;
            height: 3rem;
            font-size: 1.25rem;
        }

        .pagination-btn:hover {
            background-color: #2563eb;
        }

        .pagination-btn.active {
            background-color: #1d4ed8;
        }
    </style>
</x-layout-site>
