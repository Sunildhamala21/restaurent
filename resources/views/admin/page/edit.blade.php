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
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Page</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/pages') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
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
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-meta-info-tab" data-toggle="pill" href="#custom-tabs-four-meta-info" role="tab" aria-controls="custom-tabs-four-meta-info" aria-selected="false">Meta Manager</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-four-tabContent">
                                    <!-- General Info Tab -->
                                    <div class="tab-pane fade show active" id="custom-tabs-four-general-info" role="tabpanel" aria-labelledby="custom-tabs-four-general-info-tab">
                                        
                                        <div class="form-group">
                                            <label for="name">Title</label>
                                            <input type="text" class="form-control" value="{{ old('title', $getRecord->title) }}" name="title" placeholder="Page Title">
                                        </div>

                                        <div class="form-group">
                                            <label for="image_name">Image</label>
                                            <input type="file" class="form-control" value="{{ old('image_name') }}" name="image_name" placeholder="Image">
                                            @if(!empty($getRecord->getimageUrl()))
                                                <img style="width:200px;" src="{{ $getRecord->getimageUrl() }}" alt="">
                                            @endif                                
                                        </div>

                                        <div class="form-group">
                                            <label for="name">Description</label>
                                            <textarea rows="4" cols="3" name="description" class="form-control editor" placeholder="Description">{{ old('description', $getRecord->description) }}</textarea>
                                        </div>

                                        <!-- <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" class="form-control">
                                                <option {{ ($getRecord->status == 1) ? 'selected' : '' }} value="1">Active</option>
                                                <option {{ ($getRecord->status == 0) ? 'selected' : '' }} value="0">Inactive</option>
                                            </select>
                                        </div> -->

                                    </div>

                                    <!-- Meta Information Tab -->
                                    <div class="tab-pane fade" id="custom-tabs-four-meta-info" role="tabpanel" aria-labelledby="custom-tabs-four-meta-info-tab">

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
