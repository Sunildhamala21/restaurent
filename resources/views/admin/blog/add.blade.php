@extends('admin.layouts.app')

@section('style')
<style>
    .modal .modal-dialog .modal-header{
        display: none !important;
        flex-direction: row-reverse
    }
</style>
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
                                        <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Blog</h3>
                                    </div>
                                    <div class="col-sm-6">
                                        <ol class="float-sm-right">
                                            <a href="{{ url('admin/blog') }}" class="btn btn-primary btn-sm" style="font-size:13px;">Cancel</a>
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
                                            <label for="title">Blog Title*</label>
                                            <input type="text" class="form-control" name="title" placeholder="Blog Title" value="{{ old('title') }}">
                                            <div class="text-danger">{{ $errors->first('title') }}</div>
                                        </div>

                                        <div class="form-group">
                                            <label for="image_name">Image</label>
                                            <input type="file" class="form-control" name="image_name">
                                        </div>


                                        <div class="form-group">
                                            <label for="short_description">Short Description</label>
                                            <textarea rows="4" name="short_description" class="form-control" placeholder="Short Description">{{ old('short_description') }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea rows="4" name="description" class="form-control editor" placeholder="Description">{{ old('description') }}</textarea>
                                        </div>

                                        <hr />
                                        <div class="form-group">
                                            <label>Choose Similar Blogs</label>
                                            <div class="kt-checkbox-list">
                                                @if (iterator_count($blogs))
                                                    @foreach ($blogs as $blog)
                                                        <label class="kt-checkbox kt-checkbox--brand">
                                                            <input type="checkbox" name="similar_blogs[]" value="{{ $blog->id }}"> {{ $blog->title }}
                                                            <span></span>
                                                        </label>
                                                    @endforeach
                                                @else
                                                    <p>No blogs added.</p>
                                                @endif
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
                                            <label for="seo[social_image]">Social Image</label>
                                            <input type="file" class="form-control" id="social_image" name="seo[social_image]" style="display:none;">
                                            <input type="text" class="form-control col-4" id="social_image_name" placeholder="Upload Social Image" readonly>
                                            <button class="btn btn-outline-secondary mt-2" type="button" onclick="document.getElementById('social_image').click();">Choose File</button>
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

        function sendFile(file, editor) {
            let data = new FormData();
            data.append("file", file);
            let csrfToken = $('meta[name="csrf-token"]').attr('content');
            data.append("_token", csrfToken);

            $.ajax({
                url: "{{ route('admin.description.save.image') }}",
                method: "POST",
                data: data,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log("Upload Response:", response); // Debugging

                    if (response.status === 1) {
                        // Insert image inside Summernote
                        $('.editor').summernote('insertImage', response.data);

                        // Save image URL to a hidden input field (if needed)
                        let imgUrls = $('#image_urls').val(); // Get existing URLs
                        imgUrls += (imgUrls ? ',' : '') + response.data; // Append new URL
                        $('#image_urls').val(imgUrls); // Save updated URLs
                    } else {
                        alert("Upload failed: " + response.message);
                    }
                },
                error: function(xhr) {
                    console.log("Upload Error:", xhr.responseText);
                }
            });
        }
    });
</script>
<script>
    document.getElementById('social_image').addEventListener('change', function () {
        if (this.files.length > 0) {
            document.getElementById('social_image_name').value = this.files[0].name;
        } else {
            document.getElementById('social_image_name').value = '';
        }
    });
</script>

@endsection
