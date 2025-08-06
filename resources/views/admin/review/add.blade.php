@extends('admin.layouts.app')

@section('style')
    <!-- Add custom styles here if needed -->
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
                                            <a href="{{ url('admin/reviews') }}" class="btn btn-primary btn-sm" style="font-size:13px;">Cancel</a>
                                        </ol>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    @include('admin.layouts._message')
                                </div>
                            </div>
                            <div class="card-header p-0 border-bottom-0">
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
                                            <input type="text" class="form-control" value="{{ old(key: 'title') }}" name="title" placeholder="Title">
                                        </div>

                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input type="text" class="form-control" value="{{ old(key: 'name') }}" name="name" placeholder="Name">
                                        </div>

                                        <div class="form-group">
                                            <label for="name">Email</label>
                                            <input type="text" class="form-control" value="{{ old(key: 'email') }}" name="email" placeholder="Email">
                                        </div>

                                        <div class="form-group">
                                            <label for="name">Country</label>
                                            <input type="text" class="form-control" value="{{ old(key: 'country') }}" name="country" placeholder="Country">
                                        </div>

                                        <div class="form-group">
                                            <label for="image_name">Image</label>
                                            <input type="file" class="form-control" name="image_name">
                                        </div>

                                        <div class="form-group">
                                        <label for="floating-subject">Rating</label>
                                            <select class="form-control" name="rating">
                                                <option value="">Select</option>
                                                <option value="1">⭐</option>
                                                <option value="2">⭐⭐</option>
                                                <option value="3">⭐⭐⭐</option>
                                                <option value="4">⭐⭐⭐⭐</option>
                                                <option value="5">⭐⭐⭐⭐⭐</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="floatingTextarea2">Review</label>
                                            <textarea cols="30" rows="5" name="review" class="form-control" placeholder="review">{{ old('review') }}</textarea>
                                        </div>

                                    </div>

                                </div>

                                <hr>

                                <div class="card-footer" style="background-color:#fff">
                                    <button type="submit" class="btn btn-primary">Submit</button>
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
