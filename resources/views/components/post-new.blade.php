<div class="row">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Bài viết mới</span></h2>
    @foreach ($post_list as $post)
    <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
        <div class="bg-light mb-4 border rounded overflow-hidden shadow-sm h-100">
            <div class="position-relative overflow-hidden">
                <img class="img-fluid w-100" src="{{ asset('assets/products/' . $post->thumbnail) }}" alt="{{ $post->title }}">
                <div class="position-absolute top-0 end-0 m-2 bg-warning text-dark px-2 py-1 small rounded">
                    {{ \Carbon\Carbon::parse($post->created_at)->format('d/m/Y') }}
                </div>
            </div>

            <h2{{ $post->detail }}}</h2>
            <div class="text-center py-3 px-2">
                <a class="h6 text-decoration-none text-truncate d-block mb-2" href="{{ url('post/' . $post->slug) }}">
                    {{ $post->title }}
                </a>
                <p class="small text-muted mb-2">
                    {{ Str::limit($post->description, 80) }}
                </p>
                <a href="{{ url('post/' . $post->slug) }}" class="btn btn-outline-warning btn-sm">Xem chi tiết</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
