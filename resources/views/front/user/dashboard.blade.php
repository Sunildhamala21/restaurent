@extends('front.layouts.app')
@section('style')
<style>
	.box-btn{
		padding: 10px;
		text-align: center;
		border-radius: 5px;
		box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
	}
	.box-number{
		font-size: 20px;
		font-weight: bold;
	}
	.box-title{
		font-size: 16px;
	}
</style>
@endsection
@section('title', 'Dashboard')

@section('content')

<main class="main">
        	<div class="page-header text-center" style="background-image: url({{url('assets/front/images/page-header-bg.jpg')}})">
        		<div class="container">
        			<h1 class="page-title">Dashboard</h1>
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
								    	<div class="row">
											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">{{ $TotalOrder }}</div>
													<div class="box-title">Total Order</div>
												</div>
											</div>
											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">${{ number_format($TotalAmount, 2)}}</div>
													<div class="box-title">Total Amount</div>
												</div>
											</div>
											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">{{ $TotalTodayOrder }}</div>
													<div class="box-title">Today Order</div>
												</div>
											</div>

											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">${{ number_format($TotalTodayAmount, 2)}}</div>
													<div class="box-title">Today Amount</div>
												</div>
											</div>

											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">{{ $TotalPending }}</div>
													<div class="box-title">Pending Orders</div>
												</div>
											</div>

											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">{{ $TotalInPregoress }}</div>
													<div class="box-title">In Progress Orders</div>
												</div>
											</div>

											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">{{ $TotalCompleted }}</div>
													<div class="box-title">Completed Orders</div>
												</div>
											</div>

											<div class="col-md-3" style="margin-bottom:20px;">
												<div class="box-btn">
													<div class="box-number">{{ $TotalCancelled }}</div>
													<div class="box-title">Cancelled Orders</div>
												</div>
											</div>
										</div>
								</div>
	                		</div>
	                	</div>
	                </div>
                </div>
            </div>
        </main>

@endsection

@section('script')
   
@endsection