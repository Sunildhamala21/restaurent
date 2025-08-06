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

                    <div class="card">
                        <div class="card-header">
                            <div class="row mb-2 p-2">
                            <div class="col-sm-6">
                                <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Admin Manager</h3>
                            </div>
                            <div class="col-sm-6">
                                <ol class="float-sm-right">
                                    <!-- <a href="{{ url('admin/color/add') }}" class="btn btn-primary btn-sm" style="font-size:13px;">Add New Color</a> -->
                                </ol>
                            </div>
                            </div>
                        </div>
                        <form action="" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="name">Username</label>
                                    <input type="text" class="form-control" required value="{{ old('name', $getRecord->name) }}" name="name" placeholder="Name">
                                </div>

                                <div class="form-group">
                                    <label for="name">Email</label>
                                    <input type="text" class="form-control" required name="email" value="{{ old('email', $getRecord->email) }}" placeholder="Email">
                                </div>

                                <div class="form-group">
                                    <label for="old_password">Old Password</label>
                                    <input type="password" class="form-control" required name="old_password"  placeholder="Old Password">
                                </div>

                                <div class="form-group">
                                    <label for="password">New Password</label>
                                    <input type="password" class="form-control" required name="password" placeholder="Password">
                                    <!-- <p>Do yout want to change password so please add</p> -->
                                </div>

                                <div class="form-group">
                                    <label for="cpassword">Confirm Password</label>
                                    <input type="password" class="form-control" required name="cpassword" placeholder="Confirm Password">
                                    <!-- <p>Please Similar at New Password</p> -->
                                </div>
                            
                            </div>
                            
                            <div class="card-footer">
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
@endsection