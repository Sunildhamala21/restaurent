@extends('front.layouts.app')
@section('style')

@endsection
@section('title', 'Notifications')

@section('content')

<main class="main">
        	<div class="page-header text-center" style="background-image: url({{url('assets/front/images/page-header-bg.jpg')}})">
        		<div class="container">
        			<h1 class="page-title">Notifications</h1>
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
										<th>Message</th>
										<th>Date</th>
										</tr>
									</thead>
									<tbody>
									@foreach ($getRecord as $value)
									<tr>
                                            <td style="padding:10px;">
                                            <a style="color:#000;{{ empty($value->is_read) ? 'font-weight:bold' : '' }}" href="{{ $value->url }}?noti_id={{ $value->id }}" class="dropdown-item">
                                                {{ $value->message }}
                                            </a>
											<!-- <div>
												<small>
												{{ date('d-m-Y h:i A', strtotime($value->created_at)) }}
												</small>
											</div> -->
                                            </td>
											<td>
												<small>
													{{ date('d-m-Y h:i A', strtotime($value->created_at)) }}
												</small>
											</td>
                                        </tr>
                                    @endforeach
										
									</tbody>
									</table>
									<div style="padding: 10px;float:right;">
									{!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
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