@extends('front.layouts.app')
@section('style')

@endsection
@section('title', 'orders')

@section('content')

<main class="main">
        	<div class="page-header text-center" style="background-image: url({{url('assets/front/images/page-header-bg.jpg')}})">
        		<div class="container">
        			<h1 class="page-title">Orders</h1>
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
								<table class="table table-striped">
									<thead>
										<tr>
										<th>Order Number</th>
										<th>Total Amount ($)</th>
										<th>Payment Method</th>
										<th>Status</th>
										<th>Created Date</th>
										<th>Action</th>
										</tr>
									</thead>
									<tbody>
										@foreach ($getOrder as $value)
										<tr>
										<td>{{ $value->order_number }}</td>
										<td>{{ number_format($value->total_amount, 2) }}</td>
										<td style="text-transform:capitalize">{{ $value->payment_method }}</td>
										<td>
											@if($value->status == 0)
											Pending
											@elseif($value->status == 1)
											In Progress
											@elseif($value->status == 1)
											Delivered
											@elseif($value->status == 3)
											Completed
											@elseif($value->status == 4)
											Cancelled
											@endif
										</td>
										<td>{{ date('d-m-Y h:i A', strtotime($value->created_at))}}</td>
										<td>
											<a href="{{ url('user/orders/details/'.$value->id) }}" class="btn-primary btn-sm">Details</a>
										</td>
										</tr>
										@endforeach
										
									</tbody>
									</table>
									<div style="padding: 10px;float:right;">
									{!! $getOrder->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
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