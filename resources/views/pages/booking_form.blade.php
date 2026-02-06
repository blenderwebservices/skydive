@extends('layouts.main')

@section('meta-tags')
  <title>Reserva Ahora Tu Salto En Paracaídas | Skydive Cuautla</title>
  <meta name="description" content="Reserva ahora tu salto en paracaídas. Aprovecha nuestra promoción y salta cuando quieras hasta por $1,000 pesos, ¡Vive el skydiving en Skydive Cuautla!">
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
            @if(isset($success))
                @if($success=='true')
                    <div class="alert alert-success">
                        <h3>{{ trans('success') }}</h3>
                    </div>
                @endif
            @endif
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="col-md-8">
                <div class="panel panel-primary-dark animated fadeInDown">
                    <form action="{{ route('reservas.mail') }}" method="post">
                        <div class="panel-heading">{{ trans('bookings.title') }}</div>
                        <div class="panel-body">
                            <form role="form">
                                <div class="form-group">
                                    <label for="InputName">{{ trans('bookings.name') }}</label>
                                    <input type="text" class="form-control" id="InputName" name="InputName" required>
                                </div>
                                <div class="form-group">
                                    <label for="InputEmail">{{ trans('bookings.email') }}</label>
                                    <input type="email" class="form-control" id="InputEmail" placeholder="my@email.com" name="InputEmail" required>
                                </div>
                                <div class="form-group">
                                    <label for="InputPhone">{{ trans('bookings.phone') }}</label>
                                    <input type="text" class="form-control" id="InputPhone" pattern="[0-9]{6,16}" title="Este Campo solo acepta numeros, minimo 6 y maximo 16"
                                           placeholder="5512345678" name="InputPhone"
                                           required>
                                </div>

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
                                                required
                                                >
                                    </div>
                                    <!-- /.input group -->
                                </div>

                                <div class="form-group">
                                    <label for="InputPeople">{{ trans('bookings.qty') }}</label>
                                    <input class="form-control" id="InputPeople" name="InputPeople" type="number" maxlength="2"
                                           value="" required pattern = "^[+]?([.]\d+|\d+[.]?\d*)$"
                                           title="Numbers Only"/>
                                </div>

                                <div class="form-group">
                                    <label for="InputVideoOption">{{ trans('bookings.package') }}</label>
                                    <select class="form-control" id="InputVideoOption" name="InputVideoOption">
                                        <option selected>{{ trans('bookings.package_1') }}</option>
                                        <option>{{ trans('bookings.package_2') }}</option>
                                        <option>{{ trans('bookings.package_3') }}</option>
                                        <option>{{ trans('bookings.package_4') }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="InputComments">{{ trans('bookings.comments') }}</label>
                                    <textarea class="form-control" rows="5" id="InputComments" name="InputComments" placeholder="{{ trans('bookings.comments_placeholder') }}"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="select">{{ trans('bookings.type') }}</label>
                                    <select class="form-control" id="InputTypeReservation" name="InputTypeReservation">
                                        <optgroup label="Saltos Tandem">
                                            <option> {{ trans('bookings.type_1') }} </option>
                                            <option> {{ trans('bookings.type_2') }} </option>
                                        </optgroup>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="">
                                            <p class="text-danger">{{ trans('bookings.checkdata') }}</p>
                                            <p class="text-muted">{{ trans('bookings.doubts') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <input type="submit" class="btn btn-ar btn-primary">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </form>

                </div>
            </div>
            <div class="col-md-4">
                <section>
                    <div class="panel panel-primary">
                        <div class="panel-heading"><i class="fa fa-envelope-o"></i> {{ trans('bookings.extra_info') }}</div>
                        <div class="panel-body">
                            <!-- Business Hours -->
                            <h4 class="section-title no-margin-top">{{ trans('bookings.hours') }}</h4>
                            <ul class="list-unstyled">
                                <li><strong>{{ trans('bookings.schedule') }}</strong> 9am - 6pm</li>
                            </ul>
                            <!-- Address -->
                            <h4 class="section-title no-margin-top">{{ trans('bookings.contact') }}</h4>
                            <address>
                                <strong>Skydive Cuautla</strong><br>
                                Av. Euskaro # 86,<br>
                                Colonia Industrial,<br>
                                Delegacion Gustavo A. Madero, CP. 07800 <br>
                                <abbr title="Phone">P:</abbr><phone>+52(55)55178529</phone><br>
                                Mail: <a href="#">info@skydivecuautla.com</a>
                            </address>
                            <address>
                                <strong>Skydive Puebla</strong><br>
                                <abbr title="Phone">P:</abbr><phone>+52(55)55178529</phone><br>
                                Mail: <a href="#">info@skydivepuebla.com</a>
                            </address>

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

@endsection
