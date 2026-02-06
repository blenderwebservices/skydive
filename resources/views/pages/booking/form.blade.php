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
                <div class="panel panel-primary-dark animated fadeInDown">
                    {!! FormFacade::open(array('route' => 'paypal.form.do'), ['role'=> 'form']) !!}
                        {{ csrf_field() }}
                            <div class="panel-heading">Reservación en Línea</div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        @if (count($errors)>0)
                                            <div class="alert alert-danger">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                                            @if(Session::has('alert-' . $msg))

                                                <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        @if($dz->id==1)
                                            <h2 for="InputDz">{{ trans('bookings.dropzone') }} {{ $dz->name }}</h2>
                                        @elseif($dz->id==2)
                                            <h2 for="InputDz" style="color: darkred;">{{ trans('bookings.dropzone') }} {{ $dz->name }}</h2>
                                        @elseif($dz->id==3)
                                            <h2 for="InputDz" style="color: orange;">{{ trans('bookings.dropzone') }} {{ $dz->name }}</h2>
                                        @endif
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="InputDz" name="InputDz" required style="display: none" value="{{$dz->id}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        @if($dz->id==1)
                                            <h2>Datos de la Reserva <small>Organizador</small></h2>
                                        @elseif($dz->id==2)
                                            <h2 style="color: darkred;">Datos de la Reserva <small>Organizador</small></h2>
                                        @elseif($dz->id==3)
                                            <h2 style="color: orange;">Datos de la Reserva <small>Organizador</small></h2>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="InputName">{{ trans('bookings.bname') }}</label>
                                            <input type="text" class="form-control" id="InputName" name="InputName" required value="{{ old('InputName') }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="InputLastname">{{ trans('bookings.blastname') }}</label>
                                            <input type="text" class="form-control" id="InputLastname" name="InputLastname" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="InputEmail">{{ trans('bookings.email') }}</label>
                                            <input type="email" class="form-control" id="InputEmail" placeholder="my@email.com" name="InputEmail" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="InputEmail_confirmation">{{ trans('bookings.email_confirmation') }}</label>
                                            <input type="email" class="form-control" id="InputEmail" placeholder="my@email.com" name="InputEmail_confirmation" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="InputPhone">{{ trans('bookings.phone') }}</label>
                                            <input type="text" class="form-control" id="InputPhone" pattern="[0-9]{6,16}" title="Este Campo solo acepta numeros, minimo 6 y maximo 16"
                                                   placeholder="5512345678" name="InputPhone"
                                                   required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="InputDate">{{ trans('bookings.date') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input  type="text"
                                                        name="InputDate"
                                                        id="InputDate"
                                                        class="form-control"
                                                        placeholder="DD/MM/AAAA"
                                                        pattern="^(?:(?:31(\/|-|\.)(?:0?[13578]|1[02]))\1|(?:(?:29|30)(\/|-|\.)(?:0?[1,3-9]|1[0-2])\2))(?:(?:1[6-9]|[2-9]\d)?\d{2})$|^(?:29(\/|-|\.)0?2\3(?:(?:(?:1[6-9]|[2-9]\d)?(?:0[48]|[2468][048]|[13579][26])|(?:(?:16|[2468][048]|[3579][26])00))))$|^(?:0?[1-9]|1\d|2[0-8])(\/|-|\.)(?:(?:0?[1-9])|(?:1[0-2]))\4(?:(?:1[6-9]|[2-9]\d)?\d{2})$"
                                                        title="ejemplo: 27/12/2015"
                                                        value="{{ $date->format('d-m-Y') }}"
                                                        disabled="disabled"
                                                        required
                                                >
                                                <input  type="text"
                                                        name="InputDate"
                                                        id="InputDate"
                                                        class="form-control"
                                                        placeholder="DD/MM/AAAA"
                                                        pattern="^(?:(?:31(\/|-|\.)(?:0?[13578]|1[02]))\1|(?:(?:29|30)(\/|-|\.)(?:0?[1,3-9]|1[0-2])\2))(?:(?:1[6-9]|[2-9]\d)?\d{2})$|^(?:29(\/|-|\.)0?2\3(?:(?:(?:1[6-9]|[2-9]\d)?(?:0[48]|[2468][048]|[13579][26])|(?:(?:16|[2468][048]|[3579][26])00))))$|^(?:0?[1-9]|1\d|2[0-8])(\/|-|\.)(?:(?:0?[1-9])|(?:1[0-2]))\4(?:(?:1[6-9]|[2-9]\d)?\d{2})$"
                                                        title="ejemplo: 27/12/2015"
                                                        style="display: none;"
                                                        value="{{ $date->format('d-m-Y') }}"
                                                        required
                                                >
                                            </div>
                                            <!-- /.input group -->
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">

                                        <label for="InputHour">{{ trans('bookings.hour') }}</label>
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input  type="text"
                                                    name="InputHour"
                                                    class="form-control"
                                                    value="{{ $sc->hour }}"
                                                    disabled="disabled"
                                            >
                                            <input  type="text"
                                                    name="InputHour"
                                                    id="InputHour"
                                                    class="form-control"
                                                    placeholder="DD/MM/AAAA"
                                                    title="ejemplo: 27/12/2015"
                                                    style="display: none;"
                                                    value="{{ $sc->id }}"
                                            >
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="InputPeople">
                                                {{ trans('bookings.qty') }}
                                                <span style="color: red;">({{ $sc->capacity-$dz->getBookingsPaxHours($date,$sc->hour) }} Lugares Disponibles)</span>
                                            </label>
                                            <select class="form-control" id="InputPeople" name="InputPeople">
                                                @for($i=1;$i<=($sc->capacity-$dz->getBookingsPaxHours($date,$sc->hour));$i++)
                                                    @if($i<=5)
                                                        <option value="{{ $i }}">{{ $i }}</option>
                                                    @endif
                                                @endfor

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="InputJump">Tipo de Salto</label>
                                            <input  type="text"
                                                    name="InputJump"
                                                    id="InputJump"
                                                    class="form-control"
                                                    value="{{ $dz->jumps()->first()->description }}"
                                                    disabled="disabled"
                                            >
                                            <input  type="text"
                                                    name="InputJump"
                                                    id="InputJump"
                                                    class="form-control"
                                                    style="display: none;"
                                                    value="{{ $dz->jumps()->first()->id }}"
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        @if($dz->id==1)
                                            <h2>Información Adicional</h2>
                                        @elseif($dz->id==2)
                                            <h2 style="color: darkred;">Información Adicional</h2>
                                        @elseif($dz->id==3)
                                            <h2 style="color: orange;">Información Adicional</h2>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="InputComments">{{ trans('bookings.comments') }}</label>
                                            <textarea class="form-control" rows="5" id="InputComments" name="InputComments" placeholder="{{ trans('bookings.comments_placeholder') }}"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="g-recaptcha" data-sitekey="6Le-miQTAAAAABWiUrbRE_82-WfAUtR7eZMFb-Qx"></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="">
                                            <p class="text-danger">*{{ trans('bookings.checkdata') }}</p>
                                            <p class="text-success">**{{ trans('bookings.videodata') }} <a target="_blank" href="{{route('primersalto.multimedia')}}">{{ trans('bookings.videolink') }}</a></p>
                                            <p class="text-muted">{{ trans('bookings.doubts') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 text-center">
                                        <a href="{{ URL::previous() }}" class="btn btn-ar btn-block btn-flat btn-danger">
                                            <i class="fa fa-arrow-circle-left"></i>
                                        </a>
                                    </div>
                                    <div class="col-md-6 text-center">
                                        <input type="submit" class="btn btn-ar btn-primary btn-block" value="{{ trans('bookings.process') }}">
                                    </div>
                                </div>
                            </div>
                            {!! FormFacade::close() !!}
                        </div>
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
                                        <a href="https://goo.gl/maps/DQfoArdAu9k">Carr. Tlayecac - Huitzililla, Aerodromo de Huitzililla, Huitzililla, 62720 Cuautla, MOR.</a><br>
                                        Mail: <a href="#">info@skydivecuautla.com</a><br>
                                        <strong>Skydive Puebla</strong><br>
                                        <a href="https://goo.gl/maps/hCr66pxGkQ62">Av. 6 Sur de Atlixco, Aerodrómo de Atlixco, Atlixco, PUE.</a><br>
                                        Mail: <a href="#">info@skydivepuebla.com</a><br>
                                        <strong>Skydive PuertoEscondido</strong><br>
                                        <a href="https://goo.gl/maps/HKXN1wh3vZs">Las Brisas, Playa Zicatela, 70934 Brisas de Zicatela, OAX.</a><br>
                                        Mail: <a href="#">info@skydivepuertoescondido.com</a><br>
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
                    $('#InputJump').change(function(){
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
                        var jumpid = $('#InputJump').val();
                        var qty = $(this).val();

                        $.ajax({url: "http://localhost:8000/admin/api/v1/jumps/"+jumpid,
                            success: function(result){

                                if(result!=null){
                                    $('#dep-can').html(qty);
                                    $('#dep-tot').html(qty*500);
                                    $('#com-can').html(qty);
                                    $('#com-tot').html(qty*(result.desired_price));
                                } else {
                                    $('#dep-can').html($qty);
                                    $('#dep-tot').html(qty*500);
                                }
                            },
                            error: function(result){
                                $('#dep-can').html(qty);
                                $('#dep-tot').html(qty*500);
                            }
                        });
                    });
                </script>
@endsection