<!-- <section id="hero" class="hero section dark-background">
    @if(!empty($getSlider->count()))
    @foreach ($getSlider as $slider)
    @if(!empty($slider->getimageUrl()))
    <img src="{{ $slider->getimageUrl() }}" alt="{{ $slider->title }}" data-aos="fade-in">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 d-flex flex-column align-items-center align-items-lg-start">
                <h2 data-aos="fade-up" data-aos-delay="100">{{ $slider->title }}</h2>
                <p data-aos="fade-up" data-aos-delay="200">{{ $slider->sub_title }}</p>
                <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ $slider->button_link }}" class="cta-btn">Our Menu</a>
                    <a href="{{ $slider->button_link }}" class=" btn cta-btn">{{ $slider->button_name ?? 'Book a Table' }}</a>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endforeach
    @endif
</section> -->
@if($getSlider->count())
<div class="swiper-container hero-swiper">
    <div class="swiper-wrapper">
        @foreach ($getSlider as $image)
        <div class="swiper-slide">
            <div class="image-wrapper position-relative">
                @if(!empty($image->getimageUrl()))
                <img src="{{ $image->getimageUrl() }}" alt="{{ $image->title }}" class="img-fluid w-100">
                <div class="container position-absolute top-50 start-50 translate-middle">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 d-flex flex-column align-items-center align-items-lg-start text-center text-lg-start">
                            <h2 data-aos="fade-up" class="bg-dark p-2 text-white" data-aos-delay="100">{{ $image->title }}</h2>
                            <p data-aos="fade-up" class="bg-white text-dark p-2 opacity-75" data-aos-delay="200">{{ $image->sub_title }}</p>
                            <div class="d-flex flex-column flex-sm-row gap-3 mt-4" data-aos="fade-up" data-aos-delay="300">
                                <a href="{{ $image->button_link }}" class="btn btn-primary">{{ $image->button_name ?? 'Our Menu' }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- <div class="swiper-button-next"></div> -->
    <!-- <div class="swiper-button-prev"></div> -->
    <!-- <div class="swiper-pagination"></div> -->
</div>
@endif
