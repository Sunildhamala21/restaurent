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
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Slider</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/slider') }}" class="btn btn-primary btn-sm" style="font-size:13px;">Cancel</a>
                                        </ol>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    @include('admin.layouts._message')
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="title">Title*</label>
                                    <input type="text" class="form-control" value="{{ old('title') }}" name="title" placeholder="Title">
                                    <div style="color:red">{{ $errors->first('title') }}</div>
                                </div>

                                <div class="form-group">
                                    <label for="sub_title">Sub Title</label>
                                    <input type="text" class="form-control" value="{{ old('sub_title') }}" name="sub_title" placeholder="Sub Title">
                                    <div style="color:red">{{ $errors->first('sub_title') }}</div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="button_name">Button Name</label>
                                    <input type="text" class="form-control" value="{{ old('button_name') }}" name="button_name" placeholder="Button Name">
                                    <div style="color:red">{{ $errors->first('button_name') }}</div>
                                </div>

                                <div class="form-group">
                                    <label for="button_link">Button Link</label>
                                    <input type="text" class="form-control" value="{{ old('button_link') }}" name="button_link" placeholder="Button Link">
                                    <div style="color:red">{{ $errors->first('button_link') }}</div>
                                </div>

                                <div class="form-group">
                                    <label for="image_name">Image</label>
                                    <input type="file" class="form-control" value="{{ old('image_name') }}" name="image_name" placeholder="Image">
                                </div>

                                <!-- <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control">
                                        <option {{ (old('status') == 1) ? 'seleted' : '' }} value="1">Active</option>
                                        <option {{ (old('status') == 0) ? 'seleted' : '' }} value="0">Inactive</option>
                                    </select>
                                </div> -->
                            
                            </div>

                            <hr>
                            
                            <div class="card-footer" style="background-color:#fff">
                                <button type="submit" class="btn btn-primary">Submit</button>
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