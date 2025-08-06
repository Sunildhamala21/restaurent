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
<link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote.css') }}">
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
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Dining</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/dining') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
                                            <button type="submit" class="btn btn-primary btn-sm" style="font-size:13px;">Update</button>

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
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-description-tab" data-toggle="pill" href="#custom-tabs-four-description" role="tab" aria-controls="custom-tabs-four-description" aria-selected="false">Dining Info</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-meta-info-tab" data-toggle="pill" href="#custom-tabs-four-meta-info" role="tab" aria-controls="custom-tabs-four-meta-info" aria-selected="false">Meta Manager</a>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-four-tabContent">
                                    <!-- General Info Tab -->
                                    <div class="tab-pane fade show active" id="custom-tabs-four-general-info" role="tabpanel" aria-labelledby="custom-tabs-four-general-info-tab">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="name">Dining Name*</label>
                                                    <input type="text" class="form-control" required value="{{ old('name', $dining->name) }}" name="name">
                                                    <div style="color:red">{{ $errors->first('name') }}</div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="sub_title">Sub Title</label>
                                                    <input type="text" class="form-control" value="{{ old('sub_title', $dining->sub_title) }}" name="sub_title">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="open_close_time">Sun - Fri</label>
                                                    <input type="text" class="form-control" value="{{ old('open_close_time', $dining->open_close_time) }}" name="open_close_time">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="saturday_open_close_time">Sat</label>
                                                    <input type="text" class="form-control" value="{{ old('saturday_open_close_time', $dining->saturday_open_close_time) }}" name="saturday_open_close_time">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="days">Days</label>
                                                    <input type="text" class="form-control" value="{{ old('days', $dining->days) }}" name="days">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="price">Price</label>
                                                    <input type="text" class="form-control" value="{{ old('price', $dining->price) }}" name="price">
                                                </div>
                                            </div>
                                        </div>


                                        <hr>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="short_description">Image</label>
                                                    <input type="file" name="image[]" class="form-control" multiple accept="image/*">
                                                </div>
                                            </div>
                                        </div>

                                        @if(!empty($dining->getImage->count()))
                                            <div class="row" id="sortable">
                                                @foreach ($dining->getImage as $image)
                                                    @if(!empty($image->getimageUrl()))
                                                        <div class="col-md-2 sortable_image" id="{{ $image->id }}" style="text-align:center;">
                                                            <img style="width: 90%;height:110px;" src="{{ $image->getimageUrl()}}" alt="" />
                                                            <a onclick="confirmation(event)" href="{{ url('admin/dining/image_delete/'.$image->id) }}" style="margin-top: 10px;" class="btn btn-danger btn-sm" >Delete</a>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                        <hr>
                                    </div>
                                    <!-- Description Tab -->
                                    <div class="tab-pane fade" id="custom-tabs-four-description" role="tabpanel" aria-labelledby="custom-tabs-four-description-tab">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="description">Description</label>
                                                    <textarea name="description" class="form-control editor" placeholder="Description">{{ $dining->description }}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="cuisine">Cuisine</label>
                                                    <textarea name="cuisine" class="form-control editor" placeholder="cuisine">{{ $dining->cuisine }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="capacity">Capacity</label>
                                                    <textarea name="capacity" class="form-control editor" placeholder="capacity">{{ $dining->capacity }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="facilities">Facilities</label>
                                                    <textarea name="facilities" class="form-control editor" placeholder="facilities">{{ $dining->facilities }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="contact">Contact</label>
                                                    <textarea name="contact" class="form-control editor" placeholder="contact">{{ $dining->contact }}</textarea>
                                                </div>
                                            </div>

                                        </div>

                                        <hr>
                                    </div>

                                    <!-- Meta Information Tab -->
                                    <div class="tab-pane fade" id="custom-tabs-four-meta-info" role="tabpanel" aria-labelledby="custom-tabs-four-meta-info-tab">

                                    <div class="form-group">
                                            <label for="seo[canonical_url]">Canonical Url</label>
                                            <input type="text" name="seo[canonical_url]" class="form-control" value="{{ $dining->seo->canonical_url ?? '' }}">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="seo[meta_title]">Meta Title</label>
                                            <input type="text" name="seo[meta_title]" class="form-control" value="{{ $dining->seo->meta_title ?? '' }}">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="seo[meta_keywords]">Meta Keywords</label>
                                            <textarea name="seo[meta_keywords]" class="form-control">{{ $dining->seo->meta_keywords ?? '' }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[meta_description]">Meta Description</label>
                                            <textarea name="seo[meta_description]" class="form-control">{{ $dining->seo->meta_description ?? '' }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[og_image]">Social Image</label>
                                            <input type="file" class="form-control" name="seo[og_image]">
                                            @if (!empty($dining->seo->og_image))
                                                <p class="mt-2">{{ $dining->seo->og_image }}</p>
                                            @endif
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
<script src="{{ asset('assets/plugins/summernote/summernote.js') }}"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script src="{{ url('assets/js/delete-button.js')}}"></script>
<script src="{{ url('assets/sortable/jquery-ui.js') }}"></script>
<script>
    $(document).ready(function(){
        $("#sortable").sortable({
            update :function(event, ui){
                var photo_id = new Array();
                $('.sortable_image').each(function(){
                    var id = $(this).attr('id');
                    photo_id.push(id);
                });
                    $.ajax({
                        type: "POST",
                        url: "{{ url('admin/dining_image_sortable') }}",
                        data: {
                            "photo_id": photo_id,
                            "_token": "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(data) {
                    },
                    error: function(data) {  
                    }
            });
            }
        });
    });
</script>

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

<script>
    $(document).ready(function() {
        $('.editor').summernote({
            placeholder: 'Write something...',
            tabsize: 2,
            height: 120,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onImageUpload: function(files, editor, welEditable) {
                    sendFile(files[0], this);
                },
                onMediaDelete: function(target) {
                    deleteFile(target[0].src);
                }
            }
        });

    });
</script>

@endsection
