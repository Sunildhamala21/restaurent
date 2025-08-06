
@foreach ($getBlog as $blog)

<div class="swiper-slide">
    <div class="row gy-4 event-item">
        <div class="col-lg-6">
            <img src="{{ $blog->getmediumImageUrl() }}" class="img-fluid" alt="{{ $blog->title }}">
        </div>
        <div class="col-lg-6 pt-4 pt-lg-0 content">
            <h3>{{ $blog->title }}</h3>
            <div class="price">
                <p><span>blogs</span></p>
            </div>
            <p class="fst-italic">
            {{ $blog->short_description }}
            </p>
            <a href="{{ route('front.blogs.show',['slug'=>$blog->slug]) }}" class="cta-btn border px-3 p-2">More Details</a>
        </div>
    </div>
</div>

@endforeach
