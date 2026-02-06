@extends('layouts.bookings')

@section('meta-tags')
  <title>Reservación en Línea: Cantidad de Pasajeros | Skydive Cuautla</title>
@stop

@section('content')

<header class="main-header no-margin-bottom">
    <div class="container">
        <h1 class="page-title">Reservando en {{ $dz->name }}</h1>

        <ol class="breadcrumb pull-right">
            <li><a href="/">{{ trans('titles.home') }}</a></li>
            <li class="active">{{ trans('titles.bookings') }}</li>
        </ol>
    </div>
</header>

<div class="container">
    <hr class="dotted">
    <div class="container">
        <ul class="progressbar">
            <li>Tipo de Salto</li>
            <li class="active">Cantidad de Personas</li>
            <li>Fecha & Hora</li>
            <li>Datos de Reserva</li>
            <li>Confirmación</li>
            <li>Pago</li>
        </ul>
    </div>
    <div class="progress progress-xs">
        <div class="progress-bar" role="progressbar" aria-valuenow="33.32" aria-valuemin="0" aria-valuemax="100" style="width: 33.32%">
        </div>
    </div>
    <hr class="dotted">
    @include('parts.booking.referidopor')
    <div class="row">
        <div class="col-lg-6 col-lg-offset-3 col-sm-12">
            <div class="panel panel-primary">
                <form action="{{ route('online.step.two.post',[$dz->id,$jp->id]) }}" method="post">
                    {{ csrf_field() }}
                    <div class="panel-heading">
                        <i class="fa fa-people"></i>
                        Seleccione Cantidad de Personas
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <select class="form-control" name="pax">
                                @for($i=$jp->min_users; $i<=$jp->max_users; $i++)
                                    @if($i==1)
                                        <option value="{{ $i }}"> {{ $i }} Persona</option>
                                    @else
                                        <option value="{{ $i }}"> {{ $i }} Personas</option>
                                    @endif
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-lg-6 pull-left">
                                <a href="{{ route('online.step.one',[$dz->id]) }}" class="btn btn-flat btn-block btn-danger"> Atrás </a>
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


@section('customscripts')
    @if($dz->id==2)
        <style>
            .main-header{
                background-color:rgb(231,60,60);
            }

            .pricign-box-pro{
                border-color:rgb(231,60,60);
            }

            .pricign-box-pro > .pricing-box-header{
                background-color:rgb(231,60,60);
            }
            .panel-primary{
                border-color: rgb(231,60,60);
            }

            .panel-primary .panel-heading, .panel-primary .panel-footer{
                background-color: rgb(231,60,60);
            }

            .btn-ar.btn-primary{
                background: rgb(231,60,60);
                border-color: rgb(231,60,60);
            }

        </style>
    @elseif($dz->id==3)
        <style>

            .main-header{
                background-color: rgb(237,156,40);
            }
            .pricign-box-pro{
                border-color: rgb(237,156,40);
            }

            .pricign-box-pro > .pricing-box-header {
                background-color: rgb(237,156,40);
            }

            .panel-primary{
                border-color: rgb(237,156,40);
            }

            .panel-primary .panel-heading, .panel-primary .panel-footer{
                background-color: rgb(237,156,40);
            }

            .btn-ar.btn-primary{
                background: rgb(237,156,40);
                border-color: rgb(237,156,40);
            }

        </style>
    @endif
    <style>
        .container {
            padding: 0;
        }
        .progressbar {
            counter-reset: step;
        }
        .progressbar li {
            list-style-type: none;
            width: 16.66%;
            float: left;
            font-size: 12px;
            position: relative;
            text-align: center;
            text-transform: uppercase;
            color: #7d7d7d;
        }
        .progressbar li:before {
            width: 30px;
            height: 30px;
            content: counter(step);
            counter-increment: step;
            line-height: 30px;
            border: 2px solid #7d7d7d;
            display: block;
            text-align: center;
            margin: 0 auto 10px auto;
            border-radius: 50%;
            background-color: white;
        }
        .progressbar li:after {
            width: 100%;
            height: 2px;
            content: '';
            position: absolute;
            background-color: #7d7d7d;
            top: 15px;
            left: -50%;
            z-index: -1;
        }
        .progressbar li:first-child:after {
            content: none;
        }
        .progressbar li.active {
            color: green;
        }
        .progressbar li.active:before {
            border-color: #55b776;
        }
        .progressbar li.active + li:after {
            background-color: #55b776;
        }
    </style>
@endsection
