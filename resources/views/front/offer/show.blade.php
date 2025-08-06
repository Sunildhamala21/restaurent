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

@endpush
@section('meta_og_title'){!! $offers->title ?? '' !!}@stop
@section('meta_description'){!! Str::limit($offers->description, 250) !!}@stop
@section('meta_og_description'){!! Str::limit($offers->description, 250) !!}@stop
@section('meta_og_image'){!! $offers->getimageUrl() ?? '' !!}@stop

@extends('front.layouts.front_inner')
@section('content')

<section id="dining-detail" class="dining-detail section py-5" style="background-color: #000;">
@include('front.layouts._message')

  <div class="container shadow-sm rounded p-4" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-start">
      
      <!-- Left Side: Image Slider -->
      <div class="col-md-6 mb-4">
        @if(!empty($offers->getlargeImageUrl()))
        <div class="swiper-container dining-swiper mb-4">
          <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="image-wrapper">
                  <img src="{{ $offers->getimageUrl() }}" class="dining-image" alt="{{ $offers->title }}">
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
          <h1 class="mb-2 mb-md-0">{{ $offers->title }}</h1>
          <h3><span>{{ $offers->offer_date }}</span></h3>
        </div>

          <!-- Description -->
        @if(!empty($offers->description))
          <h4 class="mt-4">Description</h4>
          <p class="text-white">{!! $offers->description !!}</p>
        @endif

        @if(!empty($offers->includes))
          <h4 class="mt-4">Incldues</h4>
          <p class="text-white">{!! $offers->includes !!}</p>
        @endif

      </div>
    </div>
  </div>
</section>



<section id="book-a-table" class="book-a-table section bg-dark">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Booking</h2>
        <p>Special Offer</p>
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
<script>
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true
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