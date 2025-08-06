@section('meta_og_title', 'Blogs')
@extends('front.layouts.front_inner')
@section('content')

<section id="herosection" class="herosection section dark-background position-relative overflow-hidden">
    <img src="{{ asset('img/hero.jpg') }}" alt="{{ __('Our Blogs') }}"
         class="img-fluid w-100 h-100 position-absolute top-0 start-0 object-fit-cover"
         style="z-index: 1;">

    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-50 text-center">
            <div class="col-lg-10 col-md-12 px-3 text-white">

                <div class="hero-text" data-aos="fade-up">

                    <h1 class="hero-title display-4 fw-bold mb-3" data-aos="fade-up" data-aos-delay="150">
					{{ __('Our Blogs') }}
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
                        <li class="breadcrumb-item active text-white" aria-current="page">Out Blogs</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>

<section id="contact" class="contact section" style="padding:0px;">

<div class="container py-5">
    <div class="row gy-4">
        @foreach ($blogs as $blog)
        <div class="col-12 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ $blog->getmediumImageUrl() }}" alt="{{ $blog->title }}" class="card-img-top img-fluid">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{ route('front.blogs.show', ['slug' => $blog->slug]) }}" class="stretched-link text-decoration-none text-dark">
                            {{ $blog->title }}
                        </a>
                    </h5>
                    <small class="text-muted"><i class="fa fa-calendar-check me-2 text-success"></i>{{ date('M d, Y', strtotime($blog->created_at)) }}</small>
                    <p class="card-text mt-2 text-dark">
                        {{ Str::limit($blog->short_description, 120) }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>



</section>

@endsection