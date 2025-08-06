@section('meta_og_title', 'Rooms')
@extends('front.layouts.front_inner')
@section('content')
<section id="herosection" class="herosection section dark-background position-relative overflow-hidden">
    <img src="{{ asset('img/hero.jpg') }}" alt="{{ __('Our Tasty Menu') }}"
         class="img-fluid w-100 h-100 position-absolute top-0 start-0 object-fit-cover"
         style="z-index: 1;">

    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-50 text-center">
            <div class="col-lg-10 col-md-12 px-3 text-white">

                <div class="hero-text" data-aos="fade-up">

                    <h1 class="hero-title display-4 fw-bold mb-3" data-aos="fade-up" data-aos-delay="150">
					            {{ __('Our Tasty Menu') }}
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
                        
                        <li class="breadcrumb-item active text-white" aria-current="page">Our Tasty Menu</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>

<section id="menu" class="menu section">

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
            <a href="{{-- {{ route('front.menus.show', $menu->slug)  }} --}}">{{ $menu->name }}</a><span>${{ number_format($menu->price, 2) }}</span>
          </div>
          <div class="menu-ingredients">
            {{ $menu->ingredients ?? 'No ingredients listed' }}
          </div>
        </div>

      @endforeach

    </div>

  </div>

</section>

@endsection

@section('script')


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.menu-filters li');
    const menuItems = document.querySelectorAll('.isotope-item');

    filterButtons.forEach(button => {
      button.addEventListener('click', function () {
        // Remove the active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('filter-active'));
        // Add the active class to the clicked button
        button.classList.add('filter-active');
        
        // Get the category filter
        const filterValue = button.getAttribute('data-filter');

        // Show or hide menu items based on the filter
        menuItems.forEach(item => {
          if (filterValue === '*' || item.classList.contains(filterValue.substring(1))) {
            item.style.display = 'block';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });
  });
</script>
@endsection