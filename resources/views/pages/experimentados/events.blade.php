@extends('layouts.main')

@section('meta-tags')
  <title>Eventos de Paracaidismo en México | Skydive Cuautla</title>
  <meta name="description" content="Somos líderes nacionales en la organización de eventos de paracaidismo, reconocidos como zona de salto afiliada a la USPA">
@stop

@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('divers.events') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.divers') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-prodivers ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            @include('parts.experimentados.sidebar')

            <!-- CONTENT -->
            <div class="col-md-9">

                <div class="row">
                    <div class="col-md-12 ">
                        <img src="{{ asset('img/events/calendario1.png') }}" width="100%">
                        <img src="{{ asset('img/events/calendario2.png') }}" width="100%">
                        <img src="{{ asset('img/events/calendario3.png') }}" width="100%">
                        <img src="{{ asset('img/events/calendario4.png') }}" width="100%">
                        {{--<div id="flipbook" style="max-height: 800px; width: 100%">--}}
                            {{--<div class="page">--}}
                                {{--<img src="{{ asset('img/events/calendario1.png') }}" width="100%">--}}
                            {{--</div>--}}
                            {{--<div class="page">--}}
                                {{--<img src="{{ asset('img/events/calendario2.png') }}" width="100%">--}}
                            {{--</div>--}}
                            {{--<div class="page">--}}
                                {{--<img src="{{ asset('img/events/calendario3.png') }}" width="100%">--}}
                            {{--</div>--}}
                            {{--<div class="page">--}}
                                {{--<img src="{{ asset('img/events/calendario4.png') }}" width="100%">--}}
                            {{--</div>--}}
                        {{--</div>--}}
                    </div>
                </div>

                <hr class="dotted">

                <section class="margin-bottom">

                </section>
            </div>

        </div>
    </div>



@endsection

@section('customscripts')

    <script src="{{ asset('js/turnjs4/lib/turn.min.js') }}"></script>
    <script type="text/javascript">
        $("#flipbook").turn({
            zoom: true,
            autoCenter: false
        });

    </script>

@endsection