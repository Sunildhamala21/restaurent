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
@section('meta_og_title'){!! $menuitems->seo->meta_title ?? $menuitems->name !!}@stop
@section('meta_og_title'){!! $menuitems->seo->meta_title ?? $menuitems->name !!}@stop
@section('meta_description'){!! $menuitems->seo->meta_description ?? '' !!}@stop
@section('meta_keywords'){!! $menuitems->seo->meta_keywords ?? '' !!}@stop
@section('meta_og_url'){!! $menuitems->seo->canonical_url ?? '' !!}@stop
@section('meta_og_description'){!! $menuitems->seo->meta_description ?? '' !!}@stop
@section('meta_og_image'){!! $menuitems->seo->ogImageUrl ?? '' !!}@stop

@extends('front.layouts.front_inner')
@section('title', 'menuitems')
@section('content')
<section id="dining-detail" class="dining-detail section py-5" style="background-color: #000;">
@include('front.layouts._message')

  <div class="container shadow-sm rounded p-4" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-start">
      
      <!-- Left Side: Image Slider -->
      <div class="col-md-6 mb-4">
        @if(!empty($menuitems->getlargeImageUrl()))
        <div class="swiper-container dining-swiper mb-4">
          <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="image-wrapper">
                  <img src="{{ $menuitems->getimageUrl() }}" class="dining-image" alt="{{ $menuitems->name }}">
                  <div class="image-overlay d-flex justify-content-center align-items-center">
                    <i class="fas fa-utensils fa-3x text-white"></i>
                  </div>
                </div>
              </div>
          </div>

          <!-- Navigation Arrows -->
          <!-- <div class="swiper-button-next"></div> -->
          <!-- <div class="swiper-button-prev"></div> -->

          <!-- Pagination Dots -->
          <!-- <div class="swiper-pagination"></div> -->
        </div>
        @endif

        <!-- Description -->
       
      </div>

      <!-- Right Side: Dining Details -->
      <div class="col-md-6 text-white">
        <div class="dining-header d-flex flex-column flex-md-row justify-content-between mb-4">
          <h1 class="mb-2 mb-md-0">{{ $menuitems->name }}</h1>
          <h3><del>${{ $menuitems->price }}</del> <span>${{ $menuitems->offer_price }}</span></h3>
        </div>

         <!-- Timing Info -->
         <!-- <h4 class="mt-4">Available</h4> -->
          @if(!empty($menuitems->quantity))
            <strong><i class="fas fa-check-square"></i> Quantity:</strong> {{ $menuitems->quantity }}
          @endif

        @if(!empty($menuitems->short_description))
          <!-- <h4 class="mt-4">short_description</h4> -->
          <p>{!! $menuitems->short_description !!}</p>
        @endif

          <!-- Description -->
        @if(!empty($menuitems->description))
          <h4 class="mt-4">Description</h4>
          <p class="text-white">{!! $menuitems->description !!}</p>
        @endif

      </div>
    </div>
  </div>
</section>



<section id="book-a-table" class="book-a-table section bg-dark">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Booking</h2>
        <p>Menu Items</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

      <form action="{{ route('front.menus.quick.store') }}" method="post" enctype="multipart/form-data" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              @csrf
              <input type="hidden" id="redirect-url" name="redirect_url" value="{{ url()->current() }}">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-4">
                  <input type="text" class="form-control" name="phone" placeholder="Your Phone" required="">
                </div>

                <div class="col-md-4">
                  <input type="text" class="form-control" name="address" placeholder="Address" required="">
                </div>

                <div class="col-md-4">
                  <input type="number" class="form-control" name="quantity" placeholder="Quantity" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                </div>

                <div class="col-md-12">
									<input type="hidden" id="recaptcha" name="g-recaptcha-response">
							  </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>

                  <button type="submit">Send Message</button>
                </div>

              </div>
            </form>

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