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
@section('title', 'Change Password')

@section('content')

<main class="main">
        	<div class="page-header text-center" style="background-image: url({{url('assets/front/images/page-header-bg.jpg')}})">
        		<div class="container">
        			<h1 class="page-title">Change Password</h1>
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
										
										<label>Old Password *</label>
											<input type="password" name="old_password" class="form-control" required>

										<div class="row">
											<div class="col-sm-6">
												<label>New Password *</label>
												<input type="password" name="password" class="form-control" required>
											</div>

											<div class="col-sm-6">
												<label>Confirm Password *</label>
												<input type="password" name="cpassword" class="form-control" required>
											</div>
										</div>

										<button type="submit" style="width: 200px;" class="btn btn-outline-primary-2 btn-order btn-block">
											Update Password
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