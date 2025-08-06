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

@section('style')
<style>
  .hero-swiper .image-wrapper {
    position: relative;
}

.hero-swiper .image-wrapper img {
    object-fit: cover;
    height: 550px;
    width: 100%;
    z-index: auto; 
  }

@media (max-width: 768px) {
    .hero-swiper .image-wrapper img {
        height: 250px;
    }
    .hero-swiper h2{
      font-size: 20px;
    }

    .hero-swiper p{
      font-size: 15px;
    }
}
</style>
@endsection
@extends('front.layouts.frontapp')
@section('content')
@include('front.layouts._message')

@include('front.elements.banner')

@include('front.elements.about')

<!-- <section id="why-us" class="why-us section">

      <div class="container section-title" data-aos="fade-up">
        <h2>WHY US</h2>
        <p>Why Choose Our Restaurant</p>
      </div>

      @include('front.elements.whychoose')

</section> -->

<section id="menu" class="menu section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Menu</h2>
    <p>{{ Setting::get('homePage')['trip_block_1']['title'] ?? '' }}</p>
  </div>

  <div class="container isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

    <div class="row" data-aos="fade-up" data-aos-delay="100">
      <div class="col-lg-12 d-flex justify-content-center">
        <ul class="menu-filters isotope-filters">
          @if($menuitems->isNotEmpty())
            <li data-filter="*" class="btn btn-inline filtr-button filtr filter-active">All</li>
          @endif

          @php
            $categories = $menuitems->pluck('category.name', 'category.id')->unique();
          @endphp

          @foreach($categories as $id => $categoryName)
            <li data-filter=".filter-{{ $id }}" class="btn btn-inline filtr-button filtr">{{ $categoryName }}</li>
          @endforeach
        </ul>
      </div>
    </div>

    <div class="row isotope-container" data-aos="fade-up" data-aos-delay="200">
      @foreach($menuitems as $menu)

        <div class="col-lg-6 menu-item isotope-item filter-{{ $menu->category->id ?? 'default' }}" data-category="{{ $menu->category->id ?? '' }}">
          <img src="{{ $menu->getlargeImageUrl() }}" class="menu-img" alt="{{ $menu->name }}">
          <div class="menu-content">
            <a href="{{--{{ route('front.menus.show', $menu->slug)  }}--}}">{{ $menu->name }}</a><span>${{ number_format($menu->price, 2) }}</span>
          </div>
          <div class="menu-ingredients">
            {{ $menu->ingredients ?? 'No ingredients listed' }}
          </div>
        </div>

      @endforeach

    </div>

  </div>

</section>

<section id="specials" class="specials section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Specials</h2>
    <p>{{ Setting::get('homePage')['trip_block_2']['title'] ?? '' }}</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row">
      <div class="col-lg-3">
        <ul class="nav nav-tabs flex-column">
          @foreach($offers as $index => $offer)
            <li class="nav-item">
              <a class="nav-link {{ $index === 0 ? 'active show' : '' }}" data-bs-toggle="tab" href="#specials-tab-{{ $index }}">
                {{ $offer->title }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>
      <div class="col-lg-9 mt-4 mt-lg-0">
        <div class="tab-content">
          @foreach($offers as $index => $offer)
            <div class="tab-pane {{ $index === 0 ? 'active show' : '' }}" id="specials-tab-{{ $index }}">
              <div class="row">
                <div class="col-lg-8 details order-2 order-lg-1">
                  <!-- <h3>{{ $offer->heading }}</h3> -->
                  <h3>{!! $offer->description !!}</h3>
                  <p class="fst-italic">{!! $offer->offer_date !!}</p>
                  <p>{{ Str::limit(strip_tags($offer->includes), 300) }}</p>
                  <a href="{{ route('front.offer.show', $offer->slug) }}" class="cta-btn border px-3 p-2">Explore more</a>
                </div>
                <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ $offer->getimageUrl() }}" alt="{{ $offer->title }}" class="img-fluid">
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>


<!-- <section id="events" class="events section">

      <img class="slider-bg" src="assets/img/events-bg.jpg" alt="" data-aos="fade-in">

      <div class="container">

        <div class="swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper-wrapper">

            @include('front.elements.blog')

          </div>
          <div class="py-2 mt-2">
            <a href="{{ route('front.blogs.index')}}" class="cta-btn border px-3 p-2">More Blogs</a>
          </div>
          <div class="swiper-pagination">
          </div>
        </div>

      </div>

</section> -->

<!-- <section id="book-a-table" class="book-a-table section" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/img/hero.jpg'); background-position: center center; background-repeat: no-repeat; background-size: cover;"> -->
<section id="book-a-table" class="book-a-table section" style=" background-color: color-mix(in srgb, var(--background-color) 90%, white 5%);">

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
            <div class="col-lg-4 col-md-6 ">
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
          <div class="form-group mt-3">
            <input type="hidden" id="recaptcha" name="g-recaptcha-response">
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


@if(isset($reviews) && count($reviews) > 0)

<section id="testimonials" class="testimonials section">

      <div class="container section-title" data-aos="fade-up">
        <h2>{{ Setting::get('homePage')['trip_block_3']['title'] ?? '' }}</h2>
        <p>What they're saying about us</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper" data-speed="600" data-delay="5000" data-breakpoints="{ &quot;320&quot;: { &quot;slidesPerView&quot;: 1, &quot;spaceBetween&quot;: 40 }, &quot;1200&quot;: { &quot;slidesPerView&quot;: 3, &quot;spaceBetween&quot;: 40 } }">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 20
                }
              }
            }
          </script>
          <div class="swiper-wrapper">
            @include('front.elements.review')
          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section>

@endif

@include('front.elements.gallery')


<section id="chefs" class="chefs section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Team</h2>
        <p>{{ Setting::get('homePage')['trip_block_4']['title'] ?? '' }}</p>
      </div>

      @include('front.elements.teams')

</section>

<section id="contact" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Contact Us</p>
      </div>

      <div class="mb-5" data-aos="fade-up" data-aos-delay="200">
        <iframe style="border:0; width: 100%; height: 400px;" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Location</h3>
                <p>{{ Setting::get('address') ?? ''}}</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Open Hours</h3>
                <p>Sunday-Saturday:<br>{{ Setting::get('office_time') ?? ''}}</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>{{ Setting::get('mobile1') ?? ''}}</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>{{ Setting::get('email') ?? ''}}</p>
              </div>
            </div><!-- End Info Item -->

          </div>

          <div class="col-lg-8">
            <form action="{{ route('front.quick.store') }}" method="post" enctype="multipart/form-data" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              @csrf
              <input type="hidden" id="redirect-url" name="redirect_url" value="{{ url()->current() }}">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="text" class="form-control" name="phone" placeholder="Your Phone" required="">
                </div>

                <div class="col-md-6">
                  <input type="text" class="form-control" name="address" placeholder="Address" required="">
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
          </div><!-- End Contact Form -->

        </div>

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

<script>
  document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".hero-swiper", {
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

@endsection