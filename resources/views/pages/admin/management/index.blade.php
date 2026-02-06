<?php $logged_user = \Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser() ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>SCS - @yield('title')</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="{{ asset('/bower_components/AdminLTE/bootstrap/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <!-- Ionicons --
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">-->
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('/bower_components/AdminLTE/dist/css/AdminLTE.min.css') }}">

  <link rel="stylesheet" href="{{ asset('/bower_components/AdminLTE/dist/css/skins/skin-black.min.css') }}">
  <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" />
  <link rel="icon" type="image/x-icon" href="favicon.ico">

  <base href="/admin/management">

  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />
  @yield('header-scripts')

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>

<body class="hold-transition skin-black sidebar-mini fixed">
<div class="wrapper">
  <!-- Main Header -->
  @include('parts.admin.header')
  <!-- Left side column. contains the logo and sidebar -->
  @if(Sentinel::getUser()->is_partner)
    @include('parts.admin.sidebar-partners')
  @elseif(Sentinel::inRole('sj-seller'))
    @include('parts.admin.sidebar-secondjump')
  @elseif(Sentinel::inRole('partners'))
    @include('parts.admin.sidebar-partners-seller')
  @elseif(Sentinel::inRole('staff-dz-divers'))
    @include('parts.admin.sidebar-divers')
  @elseif(Sentinel::inRole('staff-file-access'))
    @include('parts.admin.sidebar-download-files')
  @else
    @include('parts.admin.sidebar')
  @endif

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <app-root></app-root>
    <script type="text/javascript" src="{{ asset('ngapp/runtime.js') }}"></script>
    <script type="text/javascript" src="{{ asset('ngapp/es2015-polyfills.js') }}" nomodule></script>
    <script type="text/javascript" src="{{ asset('ngapp/polyfills.js') }}"></script>
    <script type="text/javascript" src="{{ asset('ngapp/styles.js') }}"></script>
    <script type="text/javascript" src="{{ asset('ngapp/vendor.js') }}"></script>
    <script type="text/javascript" src="{{ asset('ngapp/main.js') }}"></script>
  </div>
  <!-- /.content-wrapper -->
</div>

</body>
</html>
