@extends('layouts.main')

@section('meta-tags')
  <title>Curso de Paracaidismo: Formulario de Contacto | Skydive Cuautla</title>
  <meta name="description" content="Al querer tomar tu curso de paracaidismo pueden surgir ciertas dudas, regalanos una llamada o escribenos a través del formulario ¡Ven y aprende de los mejores!">
@stop

@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('skyuni.certifications') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.skuni') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-skyu ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            @include('parts.skyuniversity.sidebar')

                    <!-- PAGE CONTENT-->

            <div class="col-md-9">
                <div class="row">
                    <h1>{{ trans('titles.skuni') }}</h1>
                    <hr class="dotted">
                    <section>
                        <p>{{ trans('skyuni.con1') }}</p>

                        <form role="form" action="{{ route('skydiveuniversity.contactoDo') }}" method="post">
                            <div class="form-group">
                                <label for="InputName">{{ trans('skyuni.con_name') }}</label>
                                <input type="text" class="form-control" id="InputName" name="InputName">
                            </div>
                            <div class="form-group">
                                <label for="InputEmail">{{ trans('skyuni.con_email') }}</label>
                                <input type="email" class="form-control" id="InputEmail" name="InputEmail" placeholder="my@email.com">
                            </div>
                            <div class="form-group">
                                <label for="InputPhone">{{ trans('skyuni.con_tel') }}</label>
                                <input type="text" class="form-control" id="InputPhone" pattern="[0-9]{6,16}" title="Este Campo solo acepta numeros, minimo 6 y maximo 16"
                                       placeholder="5512345678" name="InputPhone">
                            </div>
                            <div class="form-group">
                                <label for="InputComments">{{ trans('skyuni.con_msg') }}</label>
                                <textarea class="form-control" id="InputMessage" rows="8" name="InputComments"></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-ar btn-primary btn-block">{{ trans('skyuni.con_send') }}</button>
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            </div>
                            <div class="clearfix"></div>
                            <hr class="dotted">
                        </form>
                    </section>

                </div>
            </div>

        </div>
    </div>
@endsection