<div class="col-lg-3 col-md-4 col-sm-6 pb-4">
    <div class="product-item bg-light mb-4 rounded shadow-sm">
        <div class="product-img position-relative overflow-hidden">
            <img class="img-fluid w-100" src="{{ asset('assets/products/' . $product->thumbnail) }}" width="200" height="200" alt="{{ $product->name }}">
            <div class="product-action position-absolute top-50 start-50 translate-middle">
                <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-shopping-cart"></i></a>
                <a class="btn btn-outline-dark btn-square" href=""><i class="far fa-heart"></i></a>
                <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-sync-alt"></i></a>
                <a class="btn btn-outline-dark btn-square" href="{{ route('site.product_detail', ['slug' => $product->slug]) }}"><i class="fa fa-search"></i></a>
            </div>
        </div>
        <div class="text-center py-4">
            <a class="h6 text-decoration-none text-truncate" href="{{ route('site.product_detail', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
            <div class="d-flex align-items-center justify-content-center mt-2">
                <h5 class="mb-0">${{ number_format($product->price_root, 2) }}</h5>
                @if ($product->price_sale)
                    <h6 class="text-muted ms-2"><del>${{ number_format($product->price_sale, 2) }}</del></h6>
                @endif
            </div>
            <div class="d-flex align-items-center justify-content-center mb-1">
                <small>Ngày ra mắt: {{ \Carbon\Carbon::parse($product->created_at)->format('d-m-Y') }}</small>
            </div>
        </div>
    </div>
</div>
