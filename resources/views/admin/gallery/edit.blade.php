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
                                            <a href="{{ url('admin/gallery') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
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
                                    <!-- <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-description-tab" data-toggle="pill" href="#custom-tabs-four-description" role="tab" aria-controls="custom-tabs-four-description" aria-selected="false">Gallery Info</a>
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
                                                    <input type="text" class="form-control" required value="{{ old('name', $gallery->name) }}" name="name">
                                                    <div style="color:red">{{ $errors->first('name') }}</div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">

                                                <div class="form-group">
                                                    <label>Category</label>
                                                    <select name="gal_category_id" class="form-control form-control-sm">
                                                        <option value="">--Select Category--</option>
                                                        @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" {!! ($gallery->gal_category_id == $category->id)?'selected':'' !!}>{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="image_name">Image</label>
                                                    <input type="file" name="image_name" class="form-control">
                                                    @if(!empty($gallery->getimageUrl()))
                                                    <img style="width:200px;" src="{{ $gallery->getimageUrl() }}" alt="">
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">

                                                <div class="form-group">
                                                    <label for="image_alt">ALT Tag</label>
                                                    <input type="text" class="form-control" value="{{ old('image_alt', $gallery->image_alt) }}" name="image_alt">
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
                                                    <textarea name="description" class="form-control editor" placeholder="Description">{{ $gallery->description }}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="cuisine">Cuisine</label>
                                                    <textarea name="cuisine" class="form-control editor" placeholder="cuisine">{{ $gallery->cuisine }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="capacity">Capacity</label>
                                                    <textarea name="capacity" class="form-control editor" placeholder="capacity">{{ $gallery->capacity }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="facilities">Facilities</label>
                                                    <textarea name="facilities" class="form-control editor" placeholder="facilities">{{ $gallery->facilities }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="contact">Contact</label>
                                                    <textarea name="contact" class="form-control editor" placeholder="contact">{{ $gallery->contact }}</textarea>
                                                </div>
                                            </div>

                                        </div>

                                        <hr>
                                    </div>

                                    <!-- Meta Information Tab -->
                                    <div class="tab-pane fade" id="custom-tabs-four-meta-info" role="tabpanel" aria-labelledby="custom-tabs-four-meta-info-tab">

                                    <div class="form-group">
                                            <label for="seo[canonical_url]">Canonical Url</label>
                                            <input type="text" name="seo[canonical_url]" class="form-control" value="{{ $gallery->seo->canonical_url ?? '' }}">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="seo[meta_title]">Meta Title</label>
                                            <input type="text" name="seo[meta_title]" class="form-control" value="{{ $gallery->seo->meta_title ?? '' }}">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="seo[meta_keywords]">Meta Keywords</label>
                                            <textarea name="seo[meta_keywords]" class="form-control">{{ $gallery->seo->meta_keywords ?? '' }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[meta_description]">Meta Description</label>
                                            <textarea name="seo[meta_description]" class="form-control">{{ $gallery->seo->meta_description ?? '' }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="seo[og_image]">Social Image</label>
                                            <input type="file" class="form-control" name="seo[og_image]">
                                            @if (!empty($gallery->seo->og_image))
                                                <p class="mt-2">{{ $gallery->seo->og_image }}</p>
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
                        url: "{{ url('admin/gallery_image_sortable') }}",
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
<!-- <script>
    $('.editor').summernote({
        height: 200, 
        codemirror: {
            theme: 'yeti'
        }
    });
</script> -->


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
    
    $(document).ready(function() {
        $('body').on('change', '#ChangeCategory', function(e) {
            var id = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ url('admin/get_sub_category') }}",
                data: {
                    "id": id,
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(data) {
                    $('#getSubCategory').html(data.html);
                },
                error: function(data) {
                    
                }
            });
        });
        var i = 101;
        $('body').delegate('.AddSize', 'click', function(){
            var html ='<tr id="DeleteSize'+i+'">\n\
                            <td>\n\
                                <input type="text" name="size['+i+'][name]"  placeholder="Name" class="form-control">\n\
                            </td>\n\
                            <td>\n\
                                <input type="text" name="size['+i+'][price]"  placeholder="Price" class="form-control">\n\
                            </td>\n\
                            <td>\n\
                                <button type="button" id="'+i+'" class="btn btn-danger btn-sm DeleteSize">Delete</button>\n\
                            </td>\n\
                        </tr>';
            i++;
            $('#AppendSize').append(html);
        });
        $('body').delegate('.DeleteSize', 'click', function(){
            var id = $(this).attr('id');
            $('#DeleteSize'+id).remove();
        });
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
