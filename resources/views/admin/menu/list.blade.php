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
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <div class="row mb-2 p-2">
                            <div class="col-sm-6">
                                <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Menu</h3>
                            </div>
                            <div class="col-sm-6">
                                <ol class="float-sm-right">
                                    <a href="{{ url('admin/menu/add') }}" class="btn btn-primary btn-sm" style="font-size:13px;"><i class="nav-icon fas fa-plus" style="color:#fff"></i> Add New</a>
                                </ol>
                            </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Name</th>
                                        <!-- <th>Slug</th> -->
                                        <th style="width: 100px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($getRecord as $key => $menu)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $menu->name }}</td>
                                        <!-- <td>{{ $menu->slug }}</td> -->
                                        <td>
                                            <a href="{{ url('admin/menu/edit/'.$menu->id) }}" class=""><i class="fas fa-edit"></i></a>
                                            &nbsp;&nbsp;
                                            <a href="{{ url('admin/menu/delete/'.$menu->id) }}" class="" onclick="confirmation(event)" class="" onclick="confirmation(event)"><i class="fa fa-trash"></i></i></a>

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script src="{{ url('assets/js/delete-button.js')}}"></script>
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
@endsection