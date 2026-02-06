<?php use Collective\Html\FormFacade; ?>


@extends('layouts.main')
@section('meta-tags')
  <title>Reservas en Línea | Skydive Cuautla</title>
  <meta name="description" content="Reserva con nosotros a través de nuestro Sistema en Línea">
@stop

@section('content')

    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">{{ trans('titles.bookings') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.bookings') }}</li>
            </ol>
        </div>
    </header>

    <div class="container">
        <hr class="dotted">
        <div class="row">

            <div class="col-md-8">
                <form method="post" action="{{ route('paypal.form.edit.do', array('bookings'=>$b->id)) }}">
                    {{ csrf_field() }}
                    <div class="panel panel-primary-dark animated fadeInDown">
                        <div class="panel-body">
                            <h3>Editar Datos de Reservacion</h3>
                            <div class="table table-responsive">
                                <table class="table table-responsive table-bordered table-hover">
                                    <tbody>
                                    <tr>
                                        <th colspan="3" class="text-center text-uppercase">Datos del Salto</th>
                                    </tr>
                                    <tr>
                                        <th>Confirmation Code</th>
                                        <td colspan="2">{{ $b->code }} </td>
                                    </tr>
                                    <tr>
                                        <th>Zona de Salto</th>
                                        <td  colspan="2">{{ $b->dropzone->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tipo de Salto</th>
                                        <td colspan="2">
                                            {{ $b->getJump()->description }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Fecha de Salto</th>
                                        <td colspan="2">{{ $b->jump_date->format('d-m-Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Hora de Salto</th>
                                        <td colspan="2">{{ $b->jump_time }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pasajeros</th>
                                        <td colspan="2">{{ $b->customers->count() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-center text-uppercase">Datos del Organizador</th>
                                    </tr>
                                    <tr>
                                        <th>Nombre(s)</th>
                                        <td>{{ $b->getLeader()->first_name}}</td>
                                        <td><input type="text" class="form-control" id="InputName" name="InputName" value="{{ old('InputName') }}"></td>
                                    </tr>
                                    <tr>
                                        <th>Apellido(s)</th>
                                        <td>{{ $b->getLeader()->last_name }}</td>
                                        <td><input type="text" class="form-control" id="InputLastname" name="InputLastname"></td>
                                    </tr>

                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $b->getLeader()->email }}</td>
                                        <td>
                                            <input type="email" class="form-control" id="InputEmail" placeholder="my@email.com" name="InputEmail">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Telefono</th>
                                        <td>{{ $b->getLeader()->phone }}
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" id="InputPhone" pattern="[0-9]{6,16}" title="Este Campo solo acepta numeros, minimo 6 y maximo 16"
                                                   placeholder="5512345678" name="InputPhone">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-center text-uppercase">Datos de Pago</th>
                                    </tr>
                                    <tr>
                                        <th >Costo del Salto</th>
                                        <td colspan="2">$ {{ $b->getJump()->desired_price }}</td>
                                    </tr>
                                    <tr>
                                        <th>Cant. Pasajeros</th>
                                        <td colspan="2">{{ $b->customers->count() }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-center text-uppercase ">Opciones de Pago</th>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="panel-footer">
                            <div class="row">
                                <form>
                                    <div class="col-lg-6">
                                        <a class="btn btn-block btn-danger" href="{{ route('paypal.calendar') }}">Salir</a>
                                    </div>

                                    <div class="col-lg-6">
                                        <button type="submit" class="btn btn-block btn-primary">Guardar y Continuar al Pago</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-4">
                <section>
                    <div class="panel panel-primary">
                        <div class="panel-heading"><i class="fa fa-envelope-o"></i> {{ trans('bookings.extra_info') }}</div>
                        <div class="panel-body">
                            <!-- Business Hours -->
                            <h4 class="section-title no-margin-top">{{ trans('bookings.hours') }}</h4>
                            <h6><abbr title="Phone">P:</abbr><phone>+52(55)55178529</phone><br></h6>
                            <ul class="list-unstyled">
                                <li><strong>{{ trans('bookings.schedule') }}</strong> 9am - 6pm</li>
                            </ul>
                            <h4 class="section-title no-margin-top"> {{ trans('bookings.contact') }}</h4>
                            <address>
                                <strong>Skydive Cuautla</strong><br>
                                Av. Euskaro # 86,<br>
                                Colonia Industrial,<br>
                                Delegacion Gustavo A. Madero, CP. 07800 <br>
                                Mail: <a href="#">info@skydivecuautla.com</a>
                            </address>

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('customscripts')

    <script>
        $('#InputTypeReservation').change(function(){
            var qty = $('#InputPeople').val();
            var jumpid = $(this).val();

            $.ajax({url: "http://localhost:8000/admin/api/v1/jumps/"+jumpid,
                success: function(result){


                    if(result!=null){
                        $('#dep-can').html(qty);
                        $('#dep-tot').html(qty*500);
                        $('#com-can').html(qty);
                        $('#com-tot').html(qty*(result.desired_price));
                    } else {
                        $('#dep-can').html(String(result.desired_price));
                    }
                },
                error: function(result){

                }
            });
        });

        $('#InputPeople').change(function(){
            var jumpid = $('#InputTypeReservation').val();
            var qty = $(this).val();

            $.ajax({url: "http://localhost:8000/admin/api/v1/jumps/"+jumpid,
                success: function(result){


                    if(result!=null){
                        $('#dep-can').html(qty);
                        $('#dep-tot').html(qty*500);
                        $('#com-can').html(qty);
                        $('#com-tot').html(qty*(result.desired_price));
                    } else {
                        $('#dep-can').html(String(result.desired_price));
                    }
                },
                error: function(result){

                }
            });
        });

        $("input:radio[name=opt]").click(function(){
            $("#payment-total").html($('input:radio[name=opt]:checked').val())
        });
    </script>
@endsection