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
@section('meta_og_title', 'Our Teams')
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
					{{ __('Our Teams') }}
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
                       
                        <li class="breadcrumb-item active text-white" aria-current="page">Our Teams</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>

<section id="chefs" class="chefs section bg-dark">

      @include('front.elements.teams')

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
<script type="text/javascript">
	$(function() {
		var session_success = '{{ $session_success ?? '' }}';
		var session_error = '{{ $session_error ?? '' }}';

		var Toast = Swal.mixin({
			toast: true,
			// position: 'top-end',
			showConfirmButton: false,
			timer: 3000,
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