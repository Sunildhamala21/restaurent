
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
<style>
   .file-upload {
        background-color: #fff !important;
        color: #000 !important;
    }
</style>
    
@endpush
@section('meta_og_title', 'Review Create')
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
					{{ __('Create Review') }}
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
                        <li class="breadcrumb-item ">
                            <a href="{{ route('front.reviews.index') }}" class="text-decoration-none">Reviews</a>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Create Review</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>


<section id="book-a-table" class="book-a-table section bg-dark">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>you asking</h2>
        <p>Create Review</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

      <form action="{{ route('front.reviews.store') }}" method="post" enctype="multipart/form-data" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              @csrf
              <input type="hidden" id="redirect-url" name="redirect_url" value="{{ url()->current() }}">
              <div class="row gy-4">

                <div class="col-md-4">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-4">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-4">
                  <input type="text" class="form-control" name="country" placeholder="Your Country" required="">
                </div>

                <div class="col-md-4 bg-dark">
                  <input type="file" class="form-control bg-dark" name="image_name" required="">
                </div>

                <div class="col-md-4">
                    <select class="form-control bg-dark text-white" required name="rating">
                        <option value="">Select Rating</option>
                        <option value="1">⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="5">⭐⭐⭐⭐⭐</option>
                    </select> 
                </div>


                <div class="col-md-4">
                  <input type="text" class="form-control" name="title" placeholder="Subject" required="">
                </div>
               
                <div class="col-md-12">
                  <textarea class="form-control" name="review" rows="6" placeholder="Review" required=""></textarea>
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