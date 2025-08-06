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
                                            <a href="{{ url('admin/slider') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
                                            <button type="submit" class="btn btn-primary btn-sm" style="font-size:13px;">Update</button>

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
                                    <input type="text" class="form-control" value="{{ old('title', $getRecord->title) }}" name="title" placeholder="Title">
                                    <div style="color:red">{{ $errors->first('title') }}</div>
                                </div>

                                <div class="form-group">
                                    <label for="sub_title">Sub Title</label>
                                    <input type="text" class="form-control" value="{{ old('sub_title', $getRecord->sub_title) }}" name="sub_title" placeholder="Sub Title">
                                    <div style="color:red">{{ $errors->first('sub_title') }}</div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="button_name">Button Name</label>
                                    <input type="text" class="form-control" value="{{ old('button_name', $getRecord->button_name) }}" name="button_name" placeholder="Button Name">
                                    <div style="color:red">{{ $errors->first('button_name') }}</div>
                                </div>

                                <div class="form-group">
                                    <label for="button_link">Button Link</label>
                                    <input type="text" class="form-control" value="{{ old('button_link', $getRecord->button_link) }}" name="button_link" placeholder="Button Link">
                                    <div style="color:red">{{ $errors->first('button_link') }}</div>
                                </div>

                                <div class="form-group">
                                    <label for="image_name">Image</label>
                                    <input type="file" name="image_name" class="form-control">
                                    @if(!empty($getRecord->getimageUrl()))
                                    <img style="width:200px;" src="{{ $getRecord->getimageUrl() }}" alt="">
                                    @endif
                                </div>

                                <!-- <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control">
                                        <option {{ ($getRecord->status == 1) ? 'selected' : '' }} value="1">Active</option>
                                        <option {{ ($getRecord->status == 0) ? 'selected' : '' }} value="0">Inactive</option>
                                    </select>
                                </div> -->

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