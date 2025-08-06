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
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Why Choose Us</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/why-choose-us') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
                                            <button type="submit" class="btn btn-primary btn-sm" style="font-size:13px;">Update</button>

                                        </ol>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    @include('admin.layouts._message')
                                </div>
                            </div>
                            
                            <div class="card-body">
                                    <!-- General Info Tab -->
                                        
                                        <div class="form-group">
                                            <label for="name">Title</label>
                                            <input type="text" class="form-control" value="{{ old('title', $getRecord->title) }}" name="title" placeholder="Title">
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
    $(document).ready(function() {
        $('.editor').summernote({
            // placeholder: 'Write something...',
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
