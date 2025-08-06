@push('style')
@endpush
@section('meta_og_title', 'Frequently Asked Questions')
@extends('front.layouts.front_inner')
@section('content')

<section id="herosection" class="herosection section dark-background position-relative overflow-hidden">
    <img src="{{ asset('img/hero.jpg') }}" alt="{{ __('Create Review') }}"
        class="img-fluid w-100 h-100 position-absolute top-0 start-0 object-fit-cover"
        style="z-index: 1;">

    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-50 text-center">
            <div class="col-lg-10 col-md-12 px-3 text-white">

                <div class="hero-text" data-aos="fade-up">

                    <h1 class="hero-title display-4 fw-bold mb-3" data-aos="fade-up" data-aos-delay="150">
                        {{ __('Frequently Asked Questions') }}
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

                        <li class="breadcrumb-item active text-white" aria-current="page">Faqs</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>

<section id="why-us" class="why-us section bg-dark">

    <!-- <div class="container section-title" data-aos="fade-up">
        <h2>Faqs</h2>
        <p>Frequently Asked Questions</p>
    </div> -->
    <div class="row">
        <div class="col-lg-10 offset-lg-1 mb-30">
            <div class="faq-info">
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    @foreach ($faq_categories as $category)
                        @if ($category->faqs->count())
                        
                            <div class="main-title py-2">
                                <h3>{{ $category->name }}</h3>
                            </div>

                            @foreach ($category->faqs as $key => $faq)
                            @php $faq_id = $category->id . '-' . $key; @endphp
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="flush-heading-{{ $faq_id }}">
                                    <button class="accordion-button collapsed" style="font-weight:bold;" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse-{{ $faq_id }}"
                                        aria-expanded="false"
                                        aria-controls="flush-collapse-{{ $faq_id }}">
                                        {{ $faq->title }}
                                    </button>
                                </h3>
                                <div id="flush-collapse-{{ $faq_id }}"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-heading-{{ $faq_id }}"
                                    data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        {!! $faq->content !!}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>


</section>


@endsection
@section('script')

@endsection