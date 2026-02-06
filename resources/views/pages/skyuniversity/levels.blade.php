@extends('layouts.main')

@section('meta-tags')
  <title>Curso de Paracaidismo: Niveles y Maniobras | Skydive Cuautla</title>
  <meta name="description" content="El curso de paracaidismo que tenemos junto con Skydive University tiene varios niveles y está aprobado a nivel mundial ¡Aprende a saltar en paracaídas solo!">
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


        <!-- SECTION LEVELS-->
                <h1>{{ trans('titles.skuni') }}</h1>
                <hr class="dotted">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>{{ trans('skyuni.level') }}</th>
                            <th>{{ trans('skyuni.desc') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><span class="label label-success">{{ trans('skyuni.lvl1_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl1theoric') }}</li>
                                    <li>{{ trans('skyuni.instr2') }}</li>
                                    <li>{{ trans('skyuni.lvl1') }}</li>
                                </ul>
                            </td>

                        </tr>
                        <tr>
                            <td><span class="label label-success">{{ trans('skyuni.lvl2_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.instr2') }}</li>
                                    <li>{{ trans('skyuni.lvl2') }}</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-success">{{ trans('skyuni.lvl3_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.instr2') }}</li>
                                    <li>{{ trans('skyuni.lvl3') }}</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-success">{{ trans('skyuni.lvl4_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl4_1') }}</li>
                                    <li>{{ trans('skyuni.lvl4_2') }}</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-success">{{ trans('skyuni.lvl5_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.instr1') }}</li>
                                    <li>{{ trans('skyuni.lvl5') }}</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-success">{{ trans('skyuni.lvl6_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.instr1') }}</li>
                                    <li>{{ trans('skyuni.lvl6') }} </li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-success">{{ trans('skyuni.lvl7_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.instr1') }}</li>
                                    <li>{{ trans('skyuni.lvl7_1') }}</li>
                                </ul>
                                <p class="alert alert-success text-center"> {{ trans('skyuni.lvl7_2') }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="success text-center">
                                {{ trans('skyuni.licA') }}
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl8_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl8') }}</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl9_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl9') }} <strong>{{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl10_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl10') }}<strong>{{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl11_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl11') }}<strong>{{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl12_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl12') }} <strong>{{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl13_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl13') }} <strong>{{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl14_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl14') }}<strong> {{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl15_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl15') }}<strong> {{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl16_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl16') }}<strong> {{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning">{{ trans('skyuni.lvl17_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl17') }}<strong> {{ trans('skyuni.coach') }}</strong></li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="label label-warning"> Hop & Pop</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvlhoppop') }}</li>
                                </ul>
                            </td>
                        </tr>

                        <tr>
                            <td><span class="label label-warning"> {{ trans('skyuni.lvl_pack') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl_packing') }}</li>
                                </ul>
                            </td>
                        </tr>

                        <tr>
                            <td><span class="label label-warning"> {{ trans('skyuni.lvl_7_solo_title') }}</span></td>
                            <td>
                                <ul>
                                    <li>{{ trans('skyuni.lvl_7_solo') }}</li>
                                </ul>
                            </td>
                        </tr>

                        </tbody>
                    </table>
                    <p class="alert alert-success text-center">{{ trans('skyuni.ask_pro') }}</p>
                    <p class="text-center">
                        <a href="{{ route('skydiveuniversity.contacto') }}" class="button button-primary text-center">{{ trans('skyuni.contact') }}</a>
                    </p>
                </div>

            </div>

        </div>
    </div>

@endsection