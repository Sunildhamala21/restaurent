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

            <div class="card">
            <div class="card-header">
                <div class="row mb-2 p-2">
                  <div class="col-sm-6">
                      <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Offers</h3>
                  </div>
                  <div class="col-sm-6">
                    <ol class="float-sm-right">
                        <a href="{{ url('admin/offer/add') }}" class="btn btn-primary btn-sm" style="font-size:13px;"><i class="nav-icon fas fa-plus" style="color:#fff"></i> Add New</a>
                    </ol>
                  </div>
                </div>
              </div>
              <div class="card-body p-2">
                <table id="dataTables" class="table table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Title</th>
                      <th>Image</th>
                      <th>Block 1</th>
                      <!-- <th>Status</th> -->
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  @foreach ($getRecord as $key => $value)
                    <tr>
                      <td>{{ $key + 1 }}</td>
                      <td>{{ $value->title }}</td>
                      <td>
                        @if(!empty($value->getthumbImageUrl()))
                          <img src="{{ $value->getthumbImageUrl() }}" alt="">
                        @endif
                      </td>
                      <td>
                        <input type="checkbox" class="block1-switch" data-id="{{ $value->id }}" {{ $value->block_1 ? 'checked' : '' }}>
                      </td>
                      <!-- <td>{{ ($value->status == 0) ? 'Inactive' : 'Active'}}</td> -->
                      <td>
                        <a href="{{ url('admin/offer/edit/'.$value->id) }}" class=""><i class="fa fa-edit"></i></i></a>
                        &nbsp;&nbsp;
                        
                        <a href="{{ url('admin/offer/delete/'.$value->id) }}" class="" onclick="confirmation(event)"><i class="fa fa-trash"></i></i></a>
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
<script>
  $(document).ready(function() {
    $('.block1-switch').bootstrapSwitch();

    $('.block1-switch').on('switchChange.bootstrapSwitch', function(event, state) {
      const id = $(this).data('id');
      const isChecked = state ? 1 : 0;

      $.post('/admin/offer/update-block1/' + id, {
        _token: '{{ csrf_token() }}',
        block_1: isChecked
      })
      .done(response => {
        Swal.fire({
          title: response.success ? 'Success!' : 'Failed!',
          text: response.success ? response.message : 'Failed to update status.',
          icon: response.success ? 'success' : 'error',
          timer: 1200,
          showConfirmButton: false
        });
        if (!response.success) {
          $('.block1-switch[data-id="' + id + '"]').bootstrapSwitch('state', !state, true);
        }
      })
      .fail(() => {
        Swal.fire({
          title: 'Error!',
          text: 'An error occurred while updating the status.',
          icon: 'error',
          timer: 1500,
          showConfirmButton: false
        });
        $('.block1-switch[data-id="' + id + '"]').bootstrapSwitch('state', !state, true);
      });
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
@endsection