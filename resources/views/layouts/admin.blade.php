<?php $logged_user = \Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser() ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>SCS - @yield('title')</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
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
    @elseif(Sentinel::inRole('partners'))
        @include('parts.admin.sidebar-partners-seller')
    @elseif(Sentinel::inRole('sj-seller'))
        @include('parts.admin.sidebar-secondjump')
        <!-- Se agrego el siguiente Rol a la base de datos pues no existia -->
    @elseif(Sentinel::inRole('staff-dz-divers'))
        @include('parts.admin.sidebar-divers')
    @elseif(Sentinel::inRole('staff-file-access'))
        @include('parts.admin.sidebar-download-files')
        <!-- Se agrego el siguiente rol con el mismo menu que el anterior rol -->
    @elseif(Sentinel::inRole('staff-seller') or Sentinel::inRole('moderator'))          
        @include('parts.admin.sidebar-partners-seller')
    @elseif(Sentinel::inRole('accounting'))
        @include('parts.admin.sidebar')
    @elseif(Sentinel::inRole('admin') or Sentinel::inRole('super-user'))     
        @include('parts.admin.sidebar')
    @elseif(Sentinel::inRole('agency'))
        @include('parts.admin.sidebar-partners')
    @elseif(Sentinel::inRole('payment-access'))
        @include('parts.admin.sidebar-partners')
    @else
        @include('sidebar-download-files')
    @endif

            <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                @yield('title')
                <small> @yield('subtitle')</small>
            </h1>
        </section>

        <!-- Main content -->
        <section class="content">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="flash-message">
                @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                    @if(Session::has('alert-' . $msg))

                        <p class="alert alert-{{ $msg }}">{!! Session::get('alert-' . $msg) !!} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    @endif
                @endforeach
            </div> <!-- end .flash-message -->
            @yield('content')
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    @include('parts.admin.footer')
            <!-- Control Sidebar -->
    @include('parts.admin.controlsidebar')
</div>
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 2.1.4 -->
<script src="{{ asset('bower_components/AdminLTE/plugins/jQuery/jQuery-2.1.4.min.js') }}"></script>
<!-- Bootstrap 3.3.5 -->
<script src="{{ asset('bower_components/AdminLTE/bootstrap/js/bootstrap.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('bower_components/AdminLTE/dist/js/app.min.js') }}"></script>

<script src="{{ asset('bower_components/AdminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>

@yield('page-scripts')

</body>
</html>
