@section('meta_og_title', 'Dining')
@extends('front.layouts.front_inner')
@section('content')

<section id="herosection" class="herosection section dark-background position-relative overflow-hidden">
    <img src="{{ asset('img/hero.jpg') }}" alt="{{ __('Our Dinings') }}"
        class="img-fluid w-100 h-100 position-absolute top-0 start-0 object-fit-cover"
        style="z-index: 1;">

    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-50 text-center">
            <div class="col-lg-10 col-md-12 px-3 text-white">

                <div class="hero-text" data-aos="fade-up">

                    <h1 class="hero-title display-4 fw-bold mb-3" data-aos="fade-up" data-aos-delay="150">
                        {{ __('Our Dinings') }}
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
                        <li class="breadcrumb-item active text-white" aria-current="page">Our Dinings</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>

<section style="background-color: color-mix(in srgb, var(--background-color) 90%, white 5%);">

<div class="container">
    <div class="row gy-4">
        @foreach ($dinings as $dining)
        <div class="col-12 col-md-6 col-lg-3 py-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 shadow border-0 rounded-4 overflow-hidden position-relative transition-transform" style="transition: transform 0.3s ease;">
                @php
                $getDiningImage = $dining->getImageSingle($dining->id);
                @endphp

                @if(!empty($getDiningImage) && !empty($getDiningImage->getimageUrl()))
                <div class="image-wrapper position-relative overflow-hidden rounded-top-4">
                    <img src="{{ $getDiningImage->getimageUrl() }}" alt="{{ $dining->name }}"
                        class="dining-image object-fit-cover w-100 h-100" loading="lazy">
                    <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center">
                        <i class="fa fa-search-plus text-white fs-3"></i>
                    </div>

                </div>
                @endif
                <div class="card-body py-2">
                    <!-- <h5 class="card-title fw-semibold mb-2">
                        <a href="{{ route('front.dining.show',['slug' =>$dining->slug]) }}" class="stretched-link text-decoration-none text-dark">
                            {{ $dining->name }}<small class="text-primary fw-bold"> ${{ $dining->price }}</small>

                        </a>
                    </h5> -->
                    <h5 class="card-title fw-semibold mb-2 d-flex justify-content-between align-items-center flex-wrap">
                        <a href="{{ route('front.dining.show', ['slug' => $dining->slug]) }}"
                        class="stretched-link text-decoration-none text-dark">
                            {{ $dining->name }}
                        </a>
                        <small class="text-primary fw-bold ms-2">${{ $dining->price }}</small>
                    </h5>
                    <div class="border"></div>
                    <ul class="list-unstyled small text-muted py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        @if(!empty($dining->days))
                        <li class="d-flex align-items-center">
                            <i class="fa fa-calendar-alt me-2 text-success"></i>
                            {{ $dining->days }} Days
                        </li>
                        @endif

                        @if(!empty($dining->saturday_open_close_time))
                        <li class="d-flex align-items-center">
                            <i class="fa fa-business-time me-2 text-warning"></i>
                            Sat: {{ $dining->saturday_open_close_time }}
                        </li>
                        @endif

                        @if(!empty($dining->open_close_time))
                        <li class="d-flex align-items-center">
                            <i class="fa fa-clock me-2 text-primary"></i>
                            Sun - Fri: {{ $dining->open_close_time }}
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>



@endsection