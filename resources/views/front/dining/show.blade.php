<?php
if (session()->has('success')) {
    $session_success = session('success');
    session()->forget('success');
}

if (session()->has('error')) {
    $session_error = session('error');
    session()->forget('error');
}
?>
@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

@endpush
@section('meta_og_title'){!! $dinings->seo->meta_title ?? $dinings->name !!}@stop
@section('meta_description'){!! $dinings->seo->meta_description ?? '' !!}@stop
@section('meta_keywords'){!! $dinings->seo->meta_keywords ?? '' !!}@stop
@section('meta_og_url'){!! $dinings->seo->canonical_url ?? '' !!}@stop
@section('meta_og_description'){!! $dinings->seo->meta_description ?? '' !!}@stop
@section('meta_og_image'){!! $dinings->seo->ogImageUrl ?? '' !!}@stop

@extends('front.layouts.front_inner')
@section('title', 'Dining')
@section('content')
<section id="dining-detail" class="dining-detail section py-5" style="background-color: #000;">
@include('front.layouts._message')

  <div class="container shadow-sm rounded p-4" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-start">
      
      <!-- Left Side: Image Slider -->
      <div class="col-md-6 mb-4">
        @if(!empty($dinings->getImage->count()))
        <div class="swiper-container dining-swiper mb-4">
          <div class="swiper-wrapper">
            @foreach ($dinings->getImage as $image)
              <div class="swiper-slide">
                <div class="image-wrapper">
                  <img src="{{ $image->getimageUrl() }}" class="dining-image" alt="{{ $dinings->name }}">
                  <div class="image-overlay d-flex justify-content-center align-items-center">
                    <i class="fas fa-utensils fa-3x text-white"></i>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <!-- Navigation Arrows -->
          <!-- <div class="swiper-button-next"></div> -->
          <!-- <div class="swiper-button-prev"></div> -->

          <!-- Pagination Dots -->
          <!-- <div class="swiper-pagination"></div> -->
        </div>
        @endif

        <!-- Timing Info -->
        <h4 class="mt-4">Available</h4>
        <ul class="list-unstyled ps-3 text-white py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
          @if(!empty($dinings->days))
            <li class="d-flex align-items-center">
                <i class="fa fa-calendar-alt me-2 text-success"></i>
                {{ $dinings->days }} Days
            </li>
            @endif

            @if(!empty($dinings->saturday_open_close_time))
            <li class="d-flex align-items-center">
                <i class="fa fa-business-time me-2 text-warning"></i>
                Sat: {{ $dinings->saturday_open_close_time }}
            </li>
            @endif

            @if(!empty($dinings->open_close_time))
            <li class="d-flex align-items-center">
                <i class="fa fa-clock me-2 text-primary"></i>
                Sun - Fri: {{ $dinings->open_close_time }}
            </li>
          @endif
        </ul>

        <!-- Description -->
        @if(!empty($dinings->description))
          <h4 class="mt-4">Dining Description</h4>
          <p class="text-white">{!! $dinings->description !!}</p>
        @endif
      </div>

      <!-- Right Side: Dining Details -->
      <div class="col-md-6 text-white">
        <div class="dining-header d-flex flex-column flex-md-row justify-content-between mb-4">
          <h3 class="mb-2 mb-md-0">{{ $dinings->name }}</h3>
          <h3><span>${{ $dinings->price }}</span></h3>
        </div>

        @if(!empty($dinings->sub_title))
          <h4>{!! $dinings->sub_title !!}</h4>
        @endif

        @if(!empty($dinings->cuisine))
          <h4 class="mt-4">Cuisine</h4>
          <p>{!! $dinings->cuisine !!}</p>
        @endif

        @if(!empty($dinings->capacity))
          <h4 class="mt-4">Capacity</h4>
          <p>{!! $dinings->capacity !!}</p>
        @endif

        @if(!empty($dinings->facilities))
          <h4 class="mt-4">Facilities</h4>
          <p>{!! $dinings->facilities !!}</p>
        @endif

        @if(!empty($dinings->contact))
          <h4 class="mt-4">Contact</h4>
          <p>{!! $dinings->contact !!}</p>
        @endif
      </div>
    </div>
  </div>
</section>



<section id="book-a-table" class="book-a-table section bg-dark">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>RESERVATION</h2>
        <p>Book a Table</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <form action="{{ route('front.home.booking.store') }}" method="post" enctype="multipart/form-data" role="form" class="php-email-form">
        @csrf
        <input type="hidden" id="redirect-url" name="redirect_url" value="{{ url()->current() }}">
          <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
              <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="text" class="form-control" name="phone" id="phone" placeholder="Your Phone" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="date" name="check_in" class="form-control" id="date" placeholder="Date" required="">
            </div>
            <div class="col-lg-4 col-md-6">
                <input type="time" class="form-control" name="time" id="time" placeholder="Time" required="">
            </div>
            <div class="col-lg-4 col-md-6">
              <input type="number" class="form-control" name="people" id="people" placeholder="# of people" required="">
            </div>
          </div>

          <div class="form-group mt-3">
          <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
          </div>
          <div class="form-group mb-4">
            <input type="hidden" id="recaptcha" name="g-recaptcha-response">
          </div>

          <div class="form-group mt-3">
          </div>

          <div class="text-center mt-3">
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Your booking request was sent. We will call back or send an Email to confirm your reservation. Thank you!</div>
            <button type="submit">Book a Table</button>
          </div>
        </form><!-- End Reservation Form -->

      </div>

</section>


@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".dining-swiper", {
      loop: true,
      slidesPerView: 1,
      spaceBetween: 20,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });
  });
</script>

<script src="https://www.google.com/recaptcha/api.js?render={{ config('constants.recaptcha.sitekey') }}"></script>
<script type="text/javascript">
    grecaptcha.ready(function () {
        grecaptcha.execute('{{ config("constants.recaptcha.sitekey") }}', {
                action: 'contact'
            }).then(function (token) {
            if (token) {
                document.getElementById('recaptcha').value = token;
            }
        });
    });
</script>

<!-- 

<script>
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true
        });
    });
</script> -->

<script type="text/javascript">
    
    $(function() {
        var session_success = '{{ $session_success ?? '' }}';
        var session_error = '{{ $session_error ?? '' }}';

        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });

        if (session_success) {
            Toast.fire({
                icon: 'success',
                title: session_success
            });
        }
        if (session_error) {
            Toast.fire({
                icon: 'error',
                title: session_error
            });
        }
    });
</script>

@endsection