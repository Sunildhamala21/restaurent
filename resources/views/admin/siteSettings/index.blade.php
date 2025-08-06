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
<link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote.css') }}">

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
                @include('admin.layouts._message')

                <div class="card card-primary card-outline card-outline-tabs">
                    
                            <div class="card-header p-0 border-bottom-0">
                                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-four-general-info-tab" data-toggle="pill" href="#custom-tabs-four-general-info" role="tab" aria-controls="custom-tabs-four-general-info" aria-selected="true">General</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-home-tab" data-toggle="pill" href="#custom-tabs-four-home-info" role="tab" aria-controls="custom-tabs-four-home-info" aria-selected="false">Home Page</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-contact-info-tab" data-toggle="pill" href="#custom-tabs-four-contact-info" role="tab" aria-controls="custom-tabs-four-contact-info" aria-selected="false">Contact Us</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-four-connection-info-tab" data-toggle="pill" href="#custom-tabs-four-connection-info" role="tab" aria-controls="custom-tabs-four-connection-info" aria-selected="false">Get Connected</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-four-tabContent">
                               
                                    <!-- General Info Tab -->
                                    <div class="tab-pane fade show active" id="custom-tabs-four-general-info" role="tabpanel" aria-labelledby="custom-tabs-four-general-info-tab">
                                        <form action="{{ route('admin.settings.general.store') }}" method="post" enctype="multipart/form-data">
                                            {{ csrf_field() }}

                                            <div class="row">
                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="site_name" class="col-sm-3 col-form-label">Site Name</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" name="site_name" value="{{ Setting::get('site_name') }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="email" class="col-sm-3 col-form-label">Email</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('email') }}" name="email">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="telephone" class="col-sm-3 col-form-label">Phone</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('telephone') }}" name="telephone">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="mobile1" class="col-sm-3 col-form-label">Mobile 1</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('mobile1') }}" name="mobile1">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="mobile2" class="col-sm-3 col-form-label">Mobile 2</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('mobile2') }}" name="mobile2">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="address" class="col-sm-3 col-form-label">Address</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('address') }}" name="address">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="office_time" class="col-sm-3 col-form-label">Office Time</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('office_time') }}" name="office_time">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <div class="card-footer" style="background-color:#fff;">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>

                                        </form>

                                    </div>
                                    <!-- End general info -->

                                    <!-- home page -->
                                    <div class="tab-pane fade" id="custom-tabs-four-home-info" role="tabpanel" aria-labelledby="custom-tabs-four-home--info-tab">
                                        <form action="{{ route('admin.settings.home-page.store') }}" method="post" enctype="multipart/form-data">
                                        {{ csrf_field() }}

                                            <div class="form-group">
                                                <label for="name">Title</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('homePage')['welcome']['title'] ?? '' }}" name="welcome[title]">
                                            </div>

                                            <div class="form-group">
                                                <label for="name">Sub Title</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('homePage')['welcome']['sub_title'] ?? '' }}" name="welcome[sub_title]">
                                            </div>


                                            <div class="form-group">
                                                <label for="name">Content</label>
                                                <textarea name="welcome[content]" class="form-control editor" placeholder="Content"><?= Setting::get('homePage')['welcome']['content'] ?? '' ?></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="image_name">Image</label>
                                                <input type="file" class="form-control" name="image_name">
                                                <br>
                                                    <img style="width:200px;" src="{{ Setting::getHomePageImage(Setting::get('homePage')['image_name']??null) }}" alt="">
                                            </div>

                                            <div class="form-group">
                                                <label for="block_title_1">Block Title 1</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('homePage')['trip_block_1']['title'] ?? '' }}" name="trip_block_1[title]">
                                            </div>

                                            <div class="form-group">
                                                <label for="block_title_2">Block Title 2</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('homePage')['trip_block_2']['title'] ?? '' }}" name="trip_block_2[title]">
                                            </div>

                                            <div class="form-group">
                                                <label for="block_title_3">Block Title 3</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('homePage')['trip_block_3']['title'] ?? '' }}" name="trip_block_3[title]">
                                            </div>

                                            <div class="form-group">
                                                <label for="trip_block_4">Block Title 4</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('homePage')['trip_block_4']['title'] ?? '' }}" name="trip_block_4[title]">
                                            </div>

                                            <div class="form-group">
                                                <label for="link">Video Link</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('homePage')['video']['link'] ?? '' }}" name="video[link]">
                                            </div>
                                            
                                            <hr>
                                            <div class="card-footer" style="background-color:#fff;">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>

                                        </form>
                                    </div>
                                    <!-- end home page -->

                                    <!-- contact page -->
                                    <div class="tab-pane fade" id="custom-tabs-four-contact-info" role="tabpanel" aria-labelledby="custom-tabs-four-contact-info-tab">
                                        <form action="{{ route('admin.settings.contact-us.store') }}" method="post" enctype="multipart/form-data">
                                            {{ csrf_field() }}

                                            <div class="form-group">
                                                <label for="name">Title</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('contactUs')['title'] ?? '' }}" name="title">
                                            </div>

                                            <div class="form-group">
                                                <label for="name">Sub Title</label>
                                                <input type="text" class="form-control" value="{{ Setting::get('contactUs')['sub_title'] ?? '' }}" name="sub_title">
                                            </div>


                                            <div class="form-group">
                                                <label for="name">Content</label>
                                                <textarea name="content" class="form-control editor" placeholder="Content">{{ Setting::get('contactUs')['content'] ?? '' }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="image_name">Image</label>
                                                <input type="file" class="form-control" name="image_name">
                                                <br>
                                                    <img style="width:200px;" src="{{ Setting::getContactPageImage(Setting::get('contactUs')['image_name']??null) }}" alt="">
                                            </div>

                                            <div class="form-group">
                                                <label for="name">Map Iframe</label>
                                                <textarea name="map" cols="30" rows="10" class="form-control" placeholder="Content"><?= Setting::get('contactUs')['map'] ?? '' ?></textarea>
                                            </div>
                                            
                                            <hr>
                                            <div class="card-footer" style="background-color:#fff;">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>

                                        </form>

                                    </div>
                                    <!-- end contact page -->

                                    <!-- connection page -->
                                    <div class="tab-pane fade" id="custom-tabs-four-connection-info" role="tabpanel" aria-labelledby="custom-tabs-four-connection-info-tab">
                                        <form action="{{ route('admin.settings.socialmedia.store') }}" method="post" enctype="multipart/form-data">
                                            {{ csrf_field() }}

                                            <div class="row">
                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="facebook" class="col-sm-3 col-form-label">Facebook</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('facebook') }}" name="facebook">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="instagram" class="col-sm-3 col-form-label">Instagram</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('instagram') }}" name="instagram">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="twitter" class="col-sm-3 col-form-label">Twitter</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('twitter') }}" name="twitter">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="whatsapp" class="col-sm-3 col-form-label">Whatsapp</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('whatsapp') }}" name="whatsapp">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="viber" class="col-sm-3 col-form-label">Viber</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('viber') }}" name="viber">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="youtube" class="col-sm-3 col-form-label">Youtube</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('youtube') }}" name="youtube">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="tiktok" class="col-sm-3 col-form-label">Tiktok</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('tiktok') }}" name="tiktok">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="pinterest" class="col-sm-3 col-form-label">Pinterest</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('pinterest') }}" name="pinterest">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-6">
                                                    <div class="form-group row mb-3">
                                                        <label for="flicker" class="col-sm-3 col-form-label">Flicker</label>
                                                        <div class="col-sm-9">
                                                        <input type="text" class="form-control" value="{{ Setting::get('flicker') }}" name="flicker">
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                            
                                            <hr>
                                            <div class="card-footer" style="background-color:#fff;">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>

                                        </form>
                                    </div>
                                    <!-- end connection page -->

                                </div>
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