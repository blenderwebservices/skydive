@extends('layouts.bookings')

@section('title', 'Reservación en Línea')

@section('content')
    <header class="main-header no-margin-bottom" style="background-color: darkgray;">
        <div class="container">
            <h1 class="page-title">Mi Reservación</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.bookings') }}</li>
            </ol>
        </div>
    </header>

    <div class="container">
        <h2 class=" animated fadeInUp animation-delay-14">Intruduzca el Código de la Reservación</h2>
        <hr class="dotted">
        <div class="row">
            <div class="col-lg-6 col-lg-offset-3 col-xs-12">
                <div class="panel panel-primary">
                    <form action="{{ route('ref.booking.do') }}" method="post">
                        {{ csrf_field() }}
                        <div class="panel-heading">
                            <i class="fa fa-people"></i>
                            Introduzca el Código de la Reservación
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <input type="text" class="form-control" name="code" required="required">
                            </div>
                        </div>
                        <div class="panel-footer">
                            <div class="row">
                                <div class="col-lg-6 pull-left">
                                    <a class="btn btn-flat btn-block btn-danger"> Atrás </a>
                                </div>
                                <div class="col-lg-6 pull-right">
                                    <button class="btn btn-flat btn-block btn-success" type="submit">Continuar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div style="min-height: 200px"></div>

@endsection
