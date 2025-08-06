@section('meta_og_title', 'Offers')
@extends('front.layouts.front_inner')
@section('content')
@push('style')

@endpush

<section id="herosection" class="herosection section dark-background position-relative overflow-hidden">
    <img src="{{ asset('img/hero.jpg') }}" alt="{{ __('Special Offers') }}"
        class="img-fluid w-100 h-100 position-absolute top-0 start-0 object-fit-cover"
        style="z-index: 1;">

    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-50 text-center">
            <div class="col-lg-10 col-md-12 px-3 text-white">

                <div class="hero-text" data-aos="fade-up">

                    <h1 class="hero-title display-4 fw-bold mb-3" data-aos="fade-up" data-aos-delay="150">
                        {{ __('Special Offers') }}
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
                        <li class="breadcrumb-item active text-white" aria-current="page">Special Offer</li>
                    </ol>
                </nav>


            </div>
        </div>
    </div>
</section>

<section style=" background-color: color-mix(in srgb, var(--background-color) 90%, white 5%);">
    <div class="container">
        <div class="row gy-4">
        @foreach ($offers as $offer)
            <div class="col-12 col-md-6 col-lg-3 py-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 shadow border-0  rounded-4 overflow-hidden position-relative transition-transform" style="transition: transform 0.3s ease;">
                   
                    <div class="image-wrapper position-relative overflow-hidden rounded-top-4">
                        @if(!empty($offer->getimageUrl()))
                            <img src="{{ $offer->getimageUrl() }}" alt="{{ $offer->title }}" class="dining-image object-fit-cover w-100 h-100" loading="lazy">                        >
                        @endif
                        <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center">
                            <i class="fa fa-search-plus text-white fs-3"></i>
                        </div>
    
                    </div>
                    <div class="card-body px-4 border">
                        <h5 class="card-title fw-semibold mb-2">
                            <a href="{{ route('front.offer.show',['slug' =>$offer->slug]) }}" class="stretched-link text-decoration-none text-dark">
                                {{ $offer->title }}<small class="text-primary fw-bold"></small>
                            </a>
                        </h5>
                        <ul class="list-unstyled small text-muted">
                            @if(!empty($offer->offer_date))
                            <li>
                                <i class="fa fa-calendar-check me-2 text-success"></i>{{ $offer->offer_date }}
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

@section('script')

@endsection