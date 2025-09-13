@if (count($product_list) > 0)
    <div id="product-list">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-5 mb-5">
            @foreach ($product_list as $product_row)
                <x-product-card :productrow="$product_row" />
            @endforeach
        </div>
    </div>
@else
    <h1 class="text-2xl text-danger">KHÔNG TÌM THẤY SẢN PHẨM</h1>
@endif
