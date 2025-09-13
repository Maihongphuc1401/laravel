
<div class="container-fluid pt-5 pb-3">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Sản Phẩm sale</span></h2>
    <div class="row px-xl-5">
           @foreach ( $product_list as $product_row )
           <x-product-card :productrow='$product_row' />
                @endforeach
    </div>
</div>