@push('style')
@endpush
@section('meta_og_title', 'Our Gallery')
@extends('front.layouts.front_inner')
@section('content')

<section id="herosection" class="herosection section dark-background position-relative overflow-hidden">
    <img src="{{ asset('img/hero.jpg') }}" alt="{{ __('Our Gallery') }}"
         class="img-fluid w-100 h-100 position-absolute top-0 start-0 object-fit-cover"
         style="z-index: 1;">

    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-50 text-center">
            <div class="col-lg-10 col-md-12 px-3 text-white">

                <div class="hero-text" data-aos="fade-up">

                    <h1 class="hero-title display-4 fw-bold mb-3" data-aos="fade-up" data-aos-delay="150">
					{{ __('Our Gallery') }}
                    </h1>

                    <!-- <p class="hero-subtitle fs-5 mb-0" data-aos="fade-up" data-aos-delay="200">
                        {{ __('Your Subtitle Goes Here') }}
                    </p> -->
                </div>

                <nav class="mt-4" aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item ">
                            <a href="{{ url('') }}" class="text-decoration-none">Home</a>
                        </li>
                       
                        <li class="breadcrumb-item active text-white" aria-current="page">Our Gallery</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>

@include('front.elements.gallery')


@endsection
@section('script')

<!-- <script>
    $(document).ready(function() {
        $('[data-fancybox="gallery"]').fancybox({
            loop: true,  // Allows infinite navigation
            buttons: ["zoom", "slideShow", "fullScreen", "thumbs", "close"],
            transitionEffect: "slide",
            animationEffect: "fade"
        });
    });
</script> -->
@endsection