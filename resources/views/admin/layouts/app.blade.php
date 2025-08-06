<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- <title>{{ !empty($header_title) ? $header_title : '' }} - {{ config('app.name') }}</title> -->
  <title>Admin | Dashboard</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">

  <link href="{{ asset('assets/css/drag-drop.css')}}" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-switch/3.3.4/css/bootstrap3/bootstrap-switch.min.css">

  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

  <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css')}}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <!-- <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote-bs4.min.css') }}"> -->

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fomantic-ui/2.9.2/semantic.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.semanticui.css">
  <style>
    /* html, body {
      font-size: 11px;
    } */
     .main-header{
      font-size: 16px;
     }
     .main-sidebar{
      font-size: 14px;
     }
     .navbar-nav{
      font-size: 14px;
     }
     .main-footer{
      font-size: 14px;
     }
     .container-fluid{
      font-size: 14px;
     }
    .fixed-breadcrumb {
      position: fixed;
      width: 100%;
      z-index: 10;
      font-size: 15px;
    }

    .fixed-breadcrumb nav {
      background-color: #fff;
      box-shadow: 0 2px 2px rgba(0, 0, 0, 0.1);
    }

    .swal2-toast {
      font-size: 13px;
      padding: 15px;
      height: auto;
      display: flex;
      align-items: center;
    }
    .swal2-toast .swal2-title {
      font-size: 13px !important;
    }
    
    #dataTables_wrapper .dt-info {
      display: none;
    }

    table.dataTable {
      font-size: 15px;
    }

    table.dataTable thead th {
      font-size: 15px;
    }

    table.dataTable .dt-column-order {
      font-size: 5px;
    }
  
    .header-title {
        background-color:#4b7cbc;
        font-weight: bold;
    }

    .bootstrap-switch-on{
      font-size: 10px;
    }

    /* 
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      color: white;
      border-radius: 5px;
    } */

    /* .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background-color: #1c7acc;
    } */

    /* .swal2-icon {
        font-size: 10px;
        margin: 0 10px;
    } */
  </style>
    @yield('style')

</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed" style="font-size: 17px;">

  <div class="wrapper">
    @include('admin.layouts.header')
    @yield('content')
    @include('admin.layouts.footer')
  </div>

  <!-- <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script> -->
  <script src="{{ asset('assets/plugins/jquery/jquery.js') }}"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.3/umd/popper.min.js"></script> -->

  <!-- <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script> -->
  <script src="{{ asset('assets/dist/js/adminlte.js') }}"></script>

  <script src="{{ asset('assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>

  <script src="{{ asset('assets/plugins/chart/Chart.min.js') }}"></script>

  <script src="{{ asset('assets/dist/js/demo.js') }}"></script>

  <script src="{{ asset('assets/dist/js/pages/dashboard3.js') }}"></script>
  <script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.1.7/js/dataTables.semanticui.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fomantic-ui/2.9.2/semantic.min.js"></script>
  
  <script>
    new DataTable('#dataTables');
  </script>

  <!-- <script>
    $('.editor').summernote({
      // height: 200,
      // placeholder: 'Hello stand alone ui',
      codemirror: {
        theme: 'monokai'
      },
      placeholder: 'Hello stand alone ui',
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
        ]
    });
  </script> -->


  @yield('scripts')

</body>

</html>