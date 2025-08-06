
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
            <div class="card card-primary card-outline card-outline-tabs">
              <form action="" method="post" enctype="multipart/form-data">
                {{ csrf_field() }}

                <div class="card-header">
                    <div class="row mb-2 p-2">
                        <div class="col-sm-6">
                            <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Admin</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="float-sm-right">
                                <a href="{{ url('admin/admin') }}" class="btn btn-primary btn-sm" style="font-size:13px;margin-right: 10px;">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-sm" style="font-size:13px;">Update</button>

                            </ol>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        @include('admin.layouts._message')
                    </div>
                </div>
                <div class="card-body">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name', $getRecord->name) }}" required placeholder="Enter Name">
                  </div>
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email', $getRecord->email) }}" required placeholder="Enter Email">
                    <div style="color:red">{{ $errors->first('email') }}</div>
                  </div>
                  <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="text" class="form-control" name="password" placeholder="Password">
                    <p>Do yout want to change password so please add</p>
                  </div>

                  <!-- <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" class="form-control" required>
                        <option {{ ($getRecord->status == 1) ? 'selected' : '' }} value="1">Active</option>
                        <option {{ ($getRecord->status == 0) ? 'selected' : '' }} value="0">Inactive</option>
                    </select>
                  </div> -->
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Update</button>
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

@endsection


