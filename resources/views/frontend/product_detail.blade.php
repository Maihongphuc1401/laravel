<x-layout-site title="{{ $product->name }}">
    <div class="container mt-5">
        <div class="row">
            <!-- Carousel for Product Images -->
            <div class="col-lg-5">
                <div id="product-carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner bg-light">
                        <img class="img-fluid w-100" src="{{ asset('assets/products/' . $product->thumbnail) }}" width="200" height="200" alt="{{ $product->name }}">

                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#product-carousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#product-carousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="bg-light p-4">
                    <h3>{{ $product->name }}</h3>
                    <h4 class="font-weight-semi-bold">${{ number_format($product->price_root, 2) }}</h4>
                    <p>{{ $product->description }}</p>

                    <!-- Category and Brand -->
                    <p><strong>Danh mục:</strong> {{ $product->category->name }}</p>
                    <p><strong>Thương hiệu:</strong> {{ $product->brand->name }}</p>

                    <!-- Add to Cart Button -->
                    <button class="btn btn-primary"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
                </div>
            </div>
        </div>
    </div>
    @if ($relatedProducts->count() > 0)
    <div class="related-products my-5">
        <h3 class="mb-4">Sản phẩm liên quan</h3>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @foreach ($relatedProducts as $related)
                <x-product-card :productrow="$related" />
            @endforeach
        </div>
    </div>
@endif

</x-layout-site>
