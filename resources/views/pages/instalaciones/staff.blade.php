@extends('layouts.main')

@section('meta-tags')
  <title>Staff en la Zona de Salto | Skydive Cuautla</title>
  <meta name="description" content="Tenemos los mejores instructores a nivel nacional, cada uno con multiples certificaciones y una gran cantidad de saltos.">
@stop
@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('facilities.staff') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.facilities') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-dropzone ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            @include('parts.instalaciones.sidebar')

            <!-- CONTENT -->
            <div class="col-md-9">

                <div class="row margin-top">
                    <!-- LICENSE BLOCK -->
                    <div class="col-lg-12">
                        <h1>Staff</h1>
                        <div class="panel panel-border">
                            <div class="panel-body lead lead-sm text-justify ">
                                {{ trans('facilities.staff1') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ROW DIRECTORS -->
                <div class="row margin-bottom">
                    <div class="col-lg-12">
                        <h3>Direccion</h3>
                    </div>
                    <!-------->
                    <div class="col-xs-6 col-md-6 img-responsive">
                        <img  src="{{ asset('img/staff/1.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Antonio Montaño</td>
                            </tr>
                            <tr>
                                <td>12.000+ Saltos</td>
                            </tr>

                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-6 img-responsive">
                        <img   src="{{ asset('img/staff/2.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Hector Montaño</td>
                            </tr>
                            <tr>
                                <td>850+ Saltos</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-------->
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <h3>{{ asset('staff2') }}</h3>
                    </div>
                </div>

                <!-- ROW INSTRUCTORES #1-->
                <div class="row">
                    <!-------->
                    <div class="col-xs-6 col-md-4 img-responsive">
                        <img   src="{{ asset('img/staff/francisco_ruiz.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Paco Ruiz</td>
                            </tr>
                            <tr>
                                <td>4.300+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Master Rigger, Safety & Training Advisor, AFF, Coach.
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-4 img-responsive">
                        <div class="thumbnail">
                            <img src="{{ asset('img/staff/ricardo.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive" >
                        </div>
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Ricardo</td>
                            </tr>
                            <tr>
                                <td>16.000+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Tandem Examiner, Instructor Tandem, Instructor AFF, Coach</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-4 img-responsive">
                        <img   src="{{ asset('img/staff/eren.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Eren</td>
                            </tr>
                            <tr>
                                <td>10.500+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor AFF, Instructor Tandem, Coach, Camarógrafo
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <!----
                    <div class="col-xs-6 col-md-3 img-responsive">
                        <img   src="img/staff/remi.jpg" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Remi</td>
                            </tr>
                            <tr>
                                <td>8.000+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor AFF, Freefly Instructor, Coach
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                                     ---->
                </div>

                <!-- ROW INSTRUCTORES #2-->
                <div class="row">
                    <div class="col-xs-6 col-md-3 img-responsive">
                        <img   src="{{ asset('img/staff/jorge_espino.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Jorge</td>
                            </tr>
                            <tr>
                                <td>4.000+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Piloto Privado, Tandem Instructor, Coach
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-3 img-responsive">
                        <img   src="{{ asset('img/staff/cesar.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Cesar</td>
                            </tr>
                            <tr>
                                <td>3.000+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor AFF, Coach, Camarógrafo</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-3 img-responsive">
                        <img   src="{{ asset('img/staff/miguel.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Miguel</td>
                            </tr>
                            <tr>
                                <td>2.300+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor Tandem, Camarógrafo</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-3 img-responsive">
                        <img   src="{{ asset('img/staff/jorge_gomez.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Georgie</td>
                            </tr>
                            <tr>
                                <td>2.000+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor AFF, Coach, Camarógrafo</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

                <!-- ROW INSTRUCTORES #2-->
                <div class="row">
                    <div class="col-xs-6 col-md-4 img-responsive">
                        <img   src="{{ asset('img/staff/tony.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Tony</td>
                            </tr>
                            <tr>
                                <td>2.000+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor Tandem, Coach, Camarógrafo
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-4 img-responsive">
                        <img   src="{{ asset('img/staff/joel.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Joel</td>
                            </tr>
                            <tr>
                                <td>1.400+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor Tandem, Coach, Camarógrafo
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-4 img-responsive">
                        <img   src="{{ asset('img/staff/daniel.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Daniel</td>
                            </tr>
                            <tr>
                                <td>1.300+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Instructor Tandem, Coach, Camarógrafo
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-6 col-md-4 img-responsive">
                        <img   src="{{ asset('img/staff/ilan.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive  imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Ilan</td>
                            </tr>
                            <tr>
                                <td>1.100+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Coach, Camarógrafo</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-xs-6 col-md-4 img-responsive">
                        <img   src="{{ asset('img/staff/erika.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive imageborder center-block" >
                        <table class="table table-responsive text-center">
                            <tbody>
                            <tr>
                                <td>Erika</td>
                            </tr>
                            <tr>
                                <td>600+ Saltos</td>
                            </tr>
                            <tr>
                                <td>Ratings: Coach, Camarógrafo</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection