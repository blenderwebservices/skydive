@extends('layouts.main')

@section('title', 'Contacto')

@section('content')

        <!-- Google Code for Formulario de Contacto Conversion Page -->
        <script type="text/javascript">
            /* <![CDATA[ */
            var google_conversion_id = 944342398;
            var google_conversion_language = "en";
            var google_conversion_format = "3";
            var google_conversion_color = "ffffff";
            var google_conversion_label = "_qvzCKfC2G8Q_oqmwgM";
            var google_remarketing_only = false;
            /* ]]> */
        </script>
        <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
        </script>
        <noscript>
            <div style="display:inline;">
                <img height="1" width="1" style="border-style:none;" alt="" src="//www.googleadservices.com/pagead/conversion/944342398/?label=_qvzCKfC2G8Q_oqmwgM&amp;guid=ON&amp;script=0"/>
            </div>
        </noscript>

<header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">{{ trans('titles.contact') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.contact') }}</li>
            </ol>
        </div>
    </header>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="section-title"> {{ trans('contact.title') }}</h2>
            </div>
            <div class="col-md-8">
                @if(isset($success))
                    @if($success=='true')
                        <div class="alert alert-success">
                            <h3>Datos Enviados Satisfactoriamente</h3>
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
                <section>
                    <p>{{ trans('contact.subtitle') }}</p>

                    <form role="form" action="{{ route('contacto.mail') }}" method="post">
                        <div class="form-group">
                            <label for="InputName">{{ trans('contact.name') }}</label>
                            <input type="text" class="form-control" id="InputName" name="InputName" required>
                        </div>
                        <div class="form-group">
                            <label for="InputEmail">{{ trans('contact.email') }}</label>
                            <input type="email" class="form-control" id="InputEmail" name="InputEmail" placeholder="my@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="InputPhone">{{ trans('contact.phone') }}</label>
                            <input type="text" class="form-control" id="InputPhone" pattern="[0-9]{6,16}" title="Este Campo solo acepta numeros, minimo 6 y maximo 16"
                                   placeholder="5512345678" name="InputPhone" required>
                        </div>
                        <div class="form-group">
                            <label for="InputComments">{{ trans('contact.msg') }}</label>
                            <textarea class="form-control" id="InputMessage" rows="8" name="InputComments" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-ar btn-primary btn-block">{{ trans('contact.send') }}</button>
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        </div>
                        <div class="clearfix"></div>
                        <hr class="dotted">
                    </form>
                </section>
            </div>

            <div class="col-md-4">
                <section>
                    <div class="panel panel-primary">
                        <div class="panel-heading"><i class="fa fa-envelope-o"></i>{{ trans('bookings.extra_info') }}</div>
                        <div class="panel-body">
                            <h4 class="section-title no-margin-top">{{ trans('bookings.contact') }}</h4>
                            <address>
                                <strong>Skydive Cuautla</strong><br>
                                Carretera Cuautla-Huitzililla, Aerodromo de Cuautla<br>
                                Huitzililla,<br>
                                Estado de Morelos.<br>
                                <abbr title="Phone"><i class="fa fa-phone"></i></abbr><a href="tel:+525555178529">+52 (55) 5517.8529</a><br>
                                <i class="fa fa-whatsapp"></i>+52 (55) 4236.4655 <br>
                                Mail: <a href="#">info@skydivecuautla.com</a>
                            </address>
                            <address>
                                <strong>Skydive Puebla</strong><br>
                                Av. 6 Sur de Atlixco, Aerodromo de Atlixco,<br>
                                Atlixco,<br>
                                Estado de Puebla<br>
                                <abbr title="Phone"><i class="fa fa-phone"></i></abbr><a href="tel:+525555178529">+52 (55) 5517.8529</a><br>
                                <i class="fa fa-whatsapp"></i>+52 (55) 4236.4655 <br>
                                Mail: <a href="#">info@skydivepuebla.com</a>
                            </address>


                            <!-- Business Hours -->
                            <h4 class="section-title no-margin-top">{{ trans('bookings.hours') }}</h4>
                            <ul class="list-unstyled">
                                <li><strong>{{ trans('bookings.schedule') }}</strong> 9am - 6pm</li>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <div class="row">
            <h1 class="rigth-line">{{ trans('dropzones') }}</h1>
            <div class="col-lg-6 col-sm-12">
                <h2 class="right-line">Skydive Cuautla</h2>
                <div class="well well-sm text-center">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d241807.2131884424!2d-98.7605690705078!3d18.742916407955306!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0000000000000000%3A0xf47ad91badb2b47c!2sSkydive+Cuautla!5e0!3m2!1ses!2smx!4v1446763904592" width="100%" height="300" frameborder="0" style="border:0" ></iframe>
                    <a class="button button-primary hidden-lg" href="https://www.google.com.mx/maps/place/Skydive+Cuautla/@18.7062804,-98.8965785,17z/data=!3m1!4b1!4m2!3m1!1s0x85ce66c454310a15:0xf47ad91badb2b47c?hl=es">Abrir en Aplicacion</a>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12">
                <h2 class="right-line">Skydive Puebla </h2>
                <div class="well well-sm text-center">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241719.5633532598!2d-98.67199183284549!3d18.804027170514416!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0000000000000000%3A0x89a92b9cc6cf881c!2sSkydive+Puebla!5e0!3m2!1ses!2smx!4v1446763888797" width="100%" height="300" frameborder="0" style="border:0" ></iframe>
                    <a class="button button-primary hidden-lg" href="https://www.google.com.mx/maps/place/Skydive+Puebla/@18.855301,-98.4486191,17z/data=!3m1!4b1!4m2!3m1!1s0x85cfb3022499e659:0x89a92b9cc6cf881c?hl=es">Abrir en Aplicacion</a>
                </div>
            </div>

        </div>
    </div>


@endsection