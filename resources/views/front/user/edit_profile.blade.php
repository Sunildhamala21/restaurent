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
@extends('front.layouts.app')
@section('style')

@endsection
@section('title', 'Edit Profile')

@section('content')

<main class="main">
        	<div class="page-header text-center" style="background-image: url({{url('assets/front/images/page-header-bg.jpg')}})">
        		<div class="container">
        			<h1 class="page-title">Edit Profile</h1>
        		</div>
        	</div>
            @include('front.user.navbar')

            <div class="page-content">
            	<div class="dashboard">
	                <div class="container">
	                	<div class="row">

	                		@include('front.user.sidebar')

	                		<div class="col-md-8 col-lg-9">
	                			<div class="tab-content">
									
									@include('front.layouts._message')

									<form action="" method="post">
									{{ csrf_field() }}
										<div class="row">
											<div class="col-sm-6">
												<label>First Name *</label>
												<input type="text" name="first_name" value="{{ $getRecord->name }}" class="form-control" required>
											</div>

											<div class="col-sm-6">
												<label>Last Name *</label>
												<input type="text" name="last_name" value="{{ $getRecord->last_name }}" class="form-control" required>
											</div>
										</div>
										<label>Email address</label>
											<input type="email" name="email" value="{{ $getRecord->email }}" class="form-control" readonly>

										<label>Company Name (Optional)</label>
										<input type="text" name="company_name" value="{{ $getRecord->company_name }}" class="form-control">

										<label>Country *</label>
										<input type="text" name="country" value="{{ $getRecord->country }}" class="form-control" required>

										<label>Street address *</label>
										<input type="text" class="form-control" value="{{ $getRecord->address_one }}" name="address_one" placeholder="House number and Street name" required>
										<input type="text" class="form-control" value="{{ $getRecord->address_two }}" name="address_two" placeholder="Appartments, suite, unit etc ..." required>

										<div class="row">
											<div class="col-sm-6">
												<label>Town / City *</label>
												<input type="text" name="city" value="{{ $getRecord->city }}" class="form-control" required>
											</div>

											<div class="col-sm-6">
												<label>State *</label>
												<input type="text" name="state" class="form-control" value="{{ $getRecord->city }}" required>
											</div>
										</div>

										<div class="row">
											<div class="col-sm-6">
												<label>Postcode / ZIP *</label>
												<input type="text" name="postcode" class="form-control" value="{{ $getRecord->postcode }}" required>
											</div>

											<div class="col-sm-6">
												<label>Phone *</label>
												<input type="tel" name="phone" class="form-control" value="{{ $getRecord->phone }}" required>
											</div>
										</div>

										<button type="submit" style="width: 100px;" class="btn btn-outline-primary-2 btn-order btn-block">
											Submit
										</button>
									</form>
								</div>
	                		</div>
	                	</div>
	                </div>
                </div>
            </div>
        </main>

@endsection

@section('script')
<script type="text/javascript">
    $(function() {
        var session_success = '{{ $session_success ?? '' }}';
        var session_error = '{{ $session_error ?? '' }}';

        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500,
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