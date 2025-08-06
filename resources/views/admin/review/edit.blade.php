@extends('admin.layouts.app')

@section('style')

@endsection

@section('content')
<div class="content-wrapper">

    <div class="fixed-breadcrumb">
        @include('admin.layouts.breadcrumb')
    </div>
  
    <!-- Content Header (Page header) -->
    <section class="content-header mb-3">
      <div class="container-fluid">
        <div class="row mb-2 p-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            </ol>
          </div>
        </div>
        <div class="col-sm-12">
            @include('admin.layouts._message')
        </div>
      </div>
    </section>  

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline card-outline-tabs">
                        <form action="" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}

                            <div class="card-header">
                                <div class="row mb-2 p-2">
                                    <div class="col-sm-6">
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Review</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/reviews') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
                                            <button type="submit" class="btn btn-primary btn-sm" style="font-size:13px;">Update</button>

                                        </ol>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    @include('admin.layouts._message')
                                </div>
                            </div>
                            <div class="card-header p-0 border-bottom-0">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-four-general-info-tab" data-toggle="pill" href="#custom-tabs-four-general-info" role="tab" aria-controls="custom-tabs-four-general-info" aria-selected="true">General Info</a>
                                    </li>
                                   
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-four-tabContent">
                                    <!-- General Info Tab -->
                                    <div class="tab-pane fade show active" id="custom-tabs-four-general-info" role="tabpanel" aria-labelledby="custom-tabs-four-general-info-tab">
                                        
                                        <div class="form-group">
                                            <label for="name">Title</label>
                                            <input type="text" class="form-control" value="{{ old('title', $review->title) }}" name="title" placeholder="Title">
                                        </div>

                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input type="text" class="form-control" value="{{ old('name', $review->name) }}" name="name" placeholder="Name">
                                        </div>


                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="text" class="form-control" value="{{ old('email', $review->email) }}" name="email" placeholder="Email">
                                        </div>


                                        <div class="form-group">
                                            <label for="name">Country</label>
                                            <input type="text" class="form-control" value="{{ old('country', $review->country) }}" name="country" placeholder="Country">
                                        </div>

                                        <div class="form-group">
                                            <label for="image_name">Image</label>
                                            <input type="file" class="form-control" value="{{ old('image_name') }}" name="image_name" placeholder="Image">
                                            @if(!empty($review->getimageUrl()))
                                                <img style="width:200px;" src="{{ $review->getimageUrl() }}" alt="">
                                            @endif                                
                                        </div>

                                        <div class="form-group">
                                            <label for="rating">Rating</label>
                                            <select name="rating" class="form-control">
                                                <option {{ ($review->rating == 1) ? 'selected' : '' }} value="1">⭐</option>
                                                <option {{ ($review->rating == 2) ? 'selected' : '' }} value="2">⭐⭐</option>
                                                <option {{ ($review->rating == 3) ? 'selected' : '' }} value="3">⭐⭐⭐</option>
                                                <option {{ ($review->rating == 4) ? 'selected' : '' }} value="4">⭐⭐⭐⭐</option>
                                                <option {{ ($review->rating == 5) ? 'selected' : '' }} value="5">⭐⭐⭐⭐⭐</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="name">Review</label>
                                            <textarea cols="30" rows="5" name="review" class="form-control" placeholder="Review">{{ old('review', $review->review) }}</textarea>
                                        </div>

                                    </div>

                                </div>
                                <hr>
                                <div class="card-footer" style="background-color:#fff">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@section('scripts')
 
@endsection
