@extends('layouts.main')

@section('meta-tags')
  <title>Primer Salto, F.Q.A.\'s | Skydive Cuautla</title>
  <meta name="description" content="Practica el paracaidismo de manera segura con un instructor. Aprovecha nuestra promoción y salta cuando quieras hasta por $1,000 pesos, ¡Vive el skydiving!">
@stop

@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('primersalto.faqs') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.fjump') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-tandem ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>


    <div class="container">
        <div class="row">
            @include('parts.primersalto.sidebar')

            <div class="col-md-9">

                <div class="tab-content margin-top">

                    <!-- FAQs BLOCK -->
                    <div class="row" id="faq">
                        <h2>  {{ trans('primersalto.faqs') }}</h2>
                        <hr class="dotted">
                        <div class="panel-group" id="faqs">
                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs1">
                                        {{ trans('primersalto.faq1') }}
                                    </a>
                                </div>
                                <div id="faqs1" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq1_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs2">
                                        {{ trans('primersalto.faq2') }}
                                    </a>
                                </div>
                                <div id="faqs2" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq2_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs3">
                                        {{ trans('primersalto.faq3') }}
                                    </a>
                                </div>
                                <div id="faqs3" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq3_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs4">
                                        {{ trans('primersalto.faq4') }}
                                    </a>
                                </div>
                                <div id="faqs4" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq4_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs5">
                                        {{ trans('primersalto.faq5') }}
                                    </a>
                                </div>
                                <div id="faqs5" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq5_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs6">
                                        {{ trans('primersalto.faq6') }}
                                    </a>
                                </div>
                                <div id="faqs6" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq6_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs7">
                                        {{ trans('primersalto.faq7') }}
                                    </a>
                                </div>
                                <div id="faqs7" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq7_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs8">
                                        {{ trans('primersalto.faq8') }}
                                    </a>
                                </div>
                                <div id="faqs8" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq8_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs9">
                                        {{ trans('primersalto.faq9') }}
                                    </a>
                                </div>
                                <div id="faqs9" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq9_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs10">
                                        {{ trans('primersalto.faq10') }}
                                    </a>
                                </div>
                                <div id="faqs10" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq10_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs11">
                                        {{ trans('primersalto.faq11') }}
                                    </a>
                                </div>
                                <div id="faqs11" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq11_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs12">
                                        {{ trans('primersalto.faq12') }}
                                    </a>
                                </div>
                                <div id="faqs12" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq12_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs13">
                                        {{ trans('primersalto.faq13') }}
                                    </a>
                                </div>
                                <div id="faqs13" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq13_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs14">
                                        {{ trans('primersalto.faq14') }}
                                    </a>
                                </div>
                                <div id="faqs14" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq14_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs15">
                                        {{ trans('primersalto.faq15') }}
                                    </a>
                                </div>
                                <div id="faqs15" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq15_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs16">
                                        {{ trans('primersalto.faq16') }}
                                    </a>
                                </div>
                                <div id="faqs16" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq16_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs17">
                                        {{ trans('primersalto.faq17') }}
                                    </a>
                                </div>
                                <div id="faqs17" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq17_res') }}
                                    </div>
                                </div>
                            </div>


                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs18">
                                        {{ trans('primersalto.faq18') }}
                                    </a>
                                </div>
                                <div id="faqs18" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq18_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs19">
                                        {{ trans('primersalto.faq19') }}
                                    </a>
                                </div>
                                <div id="faqs19" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq19_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs20">
                                        {{ trans('primersalto.faq20') }}
                                    </a>
                                </div>
                                <div id="faqs20" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq20_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs21">
                                        {{ trans('primersalto.faq21') }}
                                    </a>
                                </div>
                                <div id="faqs21" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq21_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs22">
                                        {{ trans('primersalto.faq22') }}
                                    </a>
                                </div>
                                <div id="faqs22" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq22_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs23">
                                        {{ trans('primersalto.faq23') }}
                                    </a>
                                </div>
                                <div id="faqs23" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq23_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs24">
                                        {{ trans('primersalto.faq24') }}
                                    </a>
                                </div>
                                <div id="faqs24" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq24_res') }}
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-primary-dark">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#faqs" href="#faqs25">
                                        {{ trans('primersalto.faq25') }}
                                    </a>
                                </div>
                                <div id="faqs25" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        {{ trans('primersalto.faq25_res') }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>


                <hr class="dotted">

                <section class="margin-bottom">

                </section>
            </div>
        </div>
    </div>

@endsection