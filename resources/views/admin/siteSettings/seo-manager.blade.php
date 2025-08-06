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
                    @include('admin.layouts._message')

                    <div class="card card-primary card-outline card-outline-tabs">
                        <div class="card-header">
                            <div class="row mb-2 p-2">
                                <div class="col-sm-6">
                                    <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Seo Manager</h3>
                                </div>
                                <div class="col-sm-6">
                                    <ol class="float-sm-right">
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">

                            <!-- home page Seo-->
                            <form action="{{ route('admin.settings.seo-manager.store') }}" method="post" enctype="multipart/form-data">
                                {{ csrf_field() }}

                                <div class="form-group">
                                    <label for="name">Meta Title</label>
                                    <input type="text" class="form-control" value="{{ Setting::get('homePageSeo')['meta_title'] ?? '' }}" name="meta_title">
                                </div>

                                <div class="form-group">
                                    <label for="name">Meta Keywords</label>
                                    <textarea name="meta_keywords" class="form-control" id="" cols="30" rows="2">{{ Setting::get('homePageSeo')['meta_keywords'] ?? '' }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="name">OG Title</label>
                                    <input type="text" class="form-control" value="{{ Setting::get('homePageSeo')['og_title'] ?? '' }}" name="og_title">
                                </div>

                                <div class="form-group">
                                    <label for="name">Og Site Name Title</label>
                                    <input type="text" class="form-control" value="{{ Setting::get('homePageSeo')['og_site_name'] ?? '' }}" name="og_site_name">
                                </div>


                                <div class="form-group">
                                    <label for="name">Og Description</label>
                                    <textarea name="og_description" class="form-control" id="" cols="30" rows="2">{{ Setting::get('homePageSeo')['og_description'] ?? '' }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="og_image">Og Image</label>
                                    <input type="file" class="form-control" name="og_image">
                                    <br>
                                    <img style="width:200px;" src="{{ Setting::getSiteSettingImage(Setting::get('homePageSeo')['og_image']??null) }}" alt="">
                                </div>

                                <hr>
                                <div class="card-footer" style="background-color:#fff;">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>

                            </form>
                            <!-- end home page Seo-->

                        </div>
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
            // position: 'top-end',
            showConfirmButton: false,
            timer: 1500,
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

    });
</script>
@endsection