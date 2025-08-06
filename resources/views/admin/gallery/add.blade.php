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
                    @include('admin.layouts._message')

                    <div class="card card-primary card-outline card-outline-tabs">
                        <form action="" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-header">
                                <div class="row mb-2 p-2">
                                    <div class="col-sm-6">
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Gallery</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/gallery') }}" class="btn btn-primary btn-sm" style="font-size:13px;">Cancel</a>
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
                                        <a class="nav-link active" id="custom-tabs-four-general-info-tab" data-toggle="pill" href="#custom-tabs-four-general-info" role="tab" aria-controls="custom-tabs-four-general-info" aria-selected="true">General</a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-description-tab" data-toggle="pill" href="#custom-tabs-four-description" role="tab" aria-controls="custom-tabs-four-description" aria-selected="false">Dining Info</a>
                                    </li> -->
                                    
                                    <!-- <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-meta-info-tab" data-toggle="pill" href="#custom-tabs-four-meta-info" role="tab" aria-controls="custom-tabs-four-meta-info" aria-selected="false">Meta Manager</a>
                                    </li> -->
                                </ul>
                            </div>

                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-four-tabContent">
                                    <!-- General Info Tab -->
                                    <div class="tab-pane fade show active" id="custom-tabs-four-general-info" role="tabpanel" aria-labelledby="custom-tabs-four-general-info-tab">
                                                
                                        <div class="row">

                                            <div class="col-md-12">

                                                <div class="form-group">
                                                    <label for="name">Name*</label>
                                                    <input type="text" class="form-control" required value="{{ old('name') }}" name="name">
                                                    <div style="color:red">{{ $errors->first('name') }}</div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">

                                                <div class="form-group">
                                                    <label>Category</label>
                                                    <select name="gal_category_id" class="form-control">
                                                        <option value="">--Select Category--</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="image_name">Image</label>
                                                    <input type="file" class="form-control" value="{{ old('image_name') }}" name="image_name" placeholder="Image">
                                                </div>
                                            </div>

                                            <div class="col-md-6">

                                                <div class="form-group">
                                                    <label for="image_alt">ALT Tag</label>
                                                    <input type="text" class="form-control" value="{{ old('image_alt') }}" name="image_alt">
                                                    <div style="color:red">{{ $errors->first('image_alt') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Description Tab -->
                                    <div class="tab-pane fade" id="custom-tabs-four-description" role="tabpanel" aria-labelledby="custom-tabs-four-description-tab">
                                        <div class="row">

                                        <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="description">Description</label>
                                                    <textarea name="description" class="form-control editor" placeholder="description">{{ old('description') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="cuisine">Cuisine</label>
                                                    <textarea name="cuisine" class="form-control editor" placeholder="cuisine">{{ old('cuisine') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="capacity">Capacity</label>
                                                    <textarea name="capacity" class="form-control editor" placeholder="capacity">{{ old('capacity') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="facilities">Facilities</label>
                                                    <textarea name="facilities" class="form-control editor" placeholder="Beds">{{ old('facilities') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="contact">Contact</label>
                                                    <textarea name="contact" class="form-control editor" placeholder="contact">{{ old('contact') }}</textarea>
                                                </div>
                                            </div>

                                        </div>
                                    </div>


                                    <!-- Meta Information Tab -->
                                    <div class="tab-pane fade" id="custom-tabs-four-meta-info" role="tabpanel" aria-labelledby="custom-tabs-four-meta-info-tab">

                                        <div class="form-group">
                                            <label for="seo[canonical_url]">Canonical URL</label>
                                            <input type="text" class="form-control" name="seo[canonical_url]" value="{{ old('seo.canonical_url') }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[meta_title]">Meta Title</label>
                                            <input type="text" name="seo[meta_title]" class="form-control" value="{{ old('seo.meta_title') }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[meta_keywords]">Meta Keywords</label>
                                            <textarea name="seo[meta_keywords]" class="form-control" rows="2">{{ old('seo.meta_keywords') }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[meta_description]">Meta Description</label>
                                            <textarea name="seo[meta_description]" class="form-control" rows="2">{{ old('seo.meta_description') }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[og_image]">Social Image</label>
                                            <input type="file" class="form-control" id="og_image" name="seo[og_image]" style="display:none;">
                                            <input type="text" class="form-control col-4" id="social_image_name" placeholder="Upload Social Image" readonly>
                                            <button class="btn btn-outline-secondary mt-2" type="button" onclick="document.getElementById('og_image').click();">Choose File</button>
                                        </div>
                                    </div>
                                </div>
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

    <script type="text/javascript">
        $(function() {
            var session_success = '{{ $session_success ?? '' }}';
            var session_error = '{{ $session_error ?? '' }}';

            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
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

    <script>
        document.getElementById('og_image').addEventListener('change', function () {
            if (this.files.length > 0) {
                document.getElementById('social_image_name').value = this.files[0].name;
            } else {
                document.getElementById('social_image_name').value = '';
            }
        });
    </script>
@endsection
