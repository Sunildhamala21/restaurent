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
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Team</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/teams') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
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
                                    <!-- <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-meta-info-tab" data-toggle="pill" href="#custom-tabs-four-meta-info" role="tab" aria-controls="custom-tabs-four-meta-info" aria-selected="false">Meta Manager</a>
                                    </li> -->
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-four-tabContent">
                                    <!-- General Info Tab -->
                                    <div class="tab-pane fade show active" id="custom-tabs-four-general-info" role="tabpanel" aria-labelledby="custom-tabs-four-general-info-tab">
                                        <div class="form-group">
                                            <label for="title">Name*</label>
                                            <input type="text" class="form-control" value="{{ old('name', $getRecord->name) }}" name="name" placeholder="Name" required>
                                            @error('name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Position</label>
                                            <input type="text" name="position" value="{{ old('position', $getRecord->position) }}" class="form-control" placeholder="Position">
                                        </div>
                                        

                                        <div class="form-group">
                                            <label for="image_name">Image</label>
                                            <input type="file" class="form-control" name="image_name" placeholder="Image">
                                            @if(!empty($getRecord->getimageUrl()))
                                                <img class="mt-2" style="width:200px;" src="{{ $getRecord->getimageUrl() }}" alt="Brand Image">
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea rows="4" name="description" class="form-control editor" placeholder="Description">{{ old('description', $getRecord->description) }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Meta Information Tab -->
                                    <!-- <div class="tab-pane fade" id="custom-tabs-four-meta-info" role="tabpanel" aria-labelledby="custom-tabs-four-meta-info-tab">

                                        <div class="form-group">
                                            <label for="seo[canonical_url]">Canonical Url</label>
                                            <input type="text" name="seo[canonical_url]" class="form-control" value="{{ $getRecord->seo->canonical_url ?? '' }}">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="seo[meta_title]">Meta Title</label>
                                            <input type="text" name="seo[meta_title]" class="form-control" value="{{ $getRecord->seo->meta_title ?? '' }}">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="seo[meta_keywords]">Meta Keywords</label>
                                            <textarea name="seo[meta_keywords]" class="form-control">{{ $getRecord->seo->meta_keywords ?? '' }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[meta_description]">Meta Description</label>
                                            <textarea name="seo[meta_description]" class="form-control">{{ $getRecord->seo->meta_description ?? '' }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[social_image]">Social Image</label>
                                            <input type="file" class="form-control" name="seo[social_image]">
                                            @if (!empty($getRecord->seo->social_image))
                                                <p class="mt-2">{{ $getRecord->seo->social_image }}</p>
                                            @endif
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                            <hr>
                                
                                <div class="card-footer" style="background-color:#fff">
                                    <button type="submit" class="btn btn-primary">Update</button>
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
