@if(!empty($galleries))
<section id="gallery" class="gallery section" style="  background-color: color-mix(in srgb, var(--background-color) 90%, white 5%);">
  <div class="container section-title" data-aos="fade-up">
    <h2>Gallery</h2>
    <p>{{ Setting::get('homePage')['trip_block_3']['title'] ?? '' }}</p>
  </div>
  <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-0">
      @foreach($galleries as $gallery)
        <div class="col-lg-3 col-md-4">
          <div class="gallery-item">
            <a href="{{ $gallery->getlargeImageUrl() }}" data-fancybox="gallery" data-caption="{{ $gallery->image_alt }}">
              <img data-src="{{ $gallery->getlargeImageUrl() }}" alt="{{ $gallery->image_alt }}" class="img-fluid lazyload">
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif