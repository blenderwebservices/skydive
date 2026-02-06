@extends('layouts.main')

@section('meta-tags')
  <title>Paracaidismo en Cuautla | Skydive Cuautla</title>
  <meta name="description" content="Practica el paracaidismo de manera segura con un instructor. Aprovecha nuestra promoción y salta cuando quieras hasta por $1,000 pesos, ¡Vive el skydiving!">
@stop

@section('content')


    <div class="p-header-o"></div>
    <div class="p-bg-content1">
        <div class="p-capa">
            <div class="p-header-b">
                <div class="container">
                    <div class="col-xs-12 col-sm-10 col-md-8 col-lg-8">
                        <div class="p-header-tleft text-center">
                            <h2>¡LLAMA AHORA!</h2>
                            <p>01 800 SKYDIVE / +52(55)55178529</p>
                            <p><i class="fa fa-whatsapp"></i> 5534489178</p>
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-4 col-lg-4">
                        <div class="p-header-tright text-center">
                            <p class="hidden-xs"><a href="{{ route('primersalto') }}">IR A PÁGINA PRINCIPAL</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="col-xs-3 col-xs-offset-9">
                    <p class="p-header-tright-xs visible-xs text-left"><a href="{{ route('primersalto') }}">PÁGINA <br> PRINCIPAL</a></p>
                </div>
            </div>
            <div class="container">
                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                    <img src="{{ asset('newlanding/images/promo/tjump-cuau.png') }}" alt="" class="img-responsive p-img-1 center-block">
                </div>
                <div class="clearfix"></div>
                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                    <p class="p-bg-black t-white text-center">CON EL MEJOR AVIÓN <br> PARA ESTE DEPORTE</p>
                    <p class="t-black text-center text-shadow-white" style="line-height: 0.7em;"><strong>CÓDIGO DE PROMOCIÓN: TJC</strong></p>
                    <p class="text-center text-shadow-white t-black" style="line-height: 0.7em;"><strong>ABR-MAY 2017</strong></p>
                </div>
                <div class="clearfix"></div>
                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                    <div class="col-xs-6 col-sm-7 col-md-7 col-lg-7 t-orange text-right t-stroke"><h1><strong>$1,490</strong></h1></div>
                    <div class="col-xs-4 col-sm-5 col-md-5 col-lg-5 t-black top-20 text-shadow-white"><strong>MIÉRCOLES A VIERNES</strong></div>
                    <div class="clearfix"></div>
                    <div class="col-xs-6 col-sm-7 col-md-7 col-lg-7 t-orange text-right t-stroke"><h1><strong>$1,550</strong></h1></div>
                    <div class="col-xs-4 col-sm-5 col-md-5 col-lg-5 t-black top-20 text-shadow-white"><strong>SÁBADO y DOMINGO</strong></div>
                </div>
                <div class="col-xs-offset-1 col-xs-10 col-sm-offset-1 col-sm-10 col-md-offset-1 col-md-10 col-lg-offset-1 col-lg-10">
                    <p class="top-20 text-shadow-white t-black">* <strong>CUPO LIMITADO / APLICA RESTRICCIONES</strong> *</p>
                </div>
            </div>
        </div>
    </div>
    <div class="p-content-2">
        <div class="container">
            <h4 class="text-center"><strong>¡APROVECHA A SALTAR EN LA ÚNICA ZONA CERTIFICADA EN MÉXICO!</strong></4>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="p-bg-section-2">
        <div class="container">
            <div class="col-xs-12 col-sm-12 col-md-7 col-lg-7">
                <h1 class="t-white text-shadow-black">EL <strong>SALTO</strong> <br> <span class="t-orange"><strong>MÁS ESPECTACULAR</strong></span> <br> EN <strong>MÉXICO</strong></h1>
                <div class="bg_group">
                    <p class="group"><strong>¿ESTAS <br> ORGANIZANDO <br> UN GRUPO?<br>¡LLÁMANOS!</strong></p>
                </div>
            </div>
            <div class="hidden-xs hidden-sm col-md-5 col-lg-5 text-center">
                <h2 class="t-white"><strong>SALTO TÁNDEM <br> ALTURA PREMIUM</strong></h2>
                <h2><div class="p-bg-black t-white">17 MIL PIES SNM</div></h2>
                <div class="p-star"><img src="{{ asset('newlanding/images/promo/reales.png') }}" class="img-responsive" alt="17 mil pies snm"></div>
                <p class="t-white">CÓDIGO DE PROMOCIÓN: TC</p>
                <div class="clearfix"></div>
                <div class="t-orange t-stroke"><h1><strong>$2,600</strong></h1></div>
                <div><a href="https://reservaparacaidismo.com/1/salto" class="t-red"><h4><strong>RESERVAR AHORA</strong></h4></a></div>
                <p>Y PUEDES REDUCIR ELPRECIO DE TU SALTO HASTA EN $1,000 CON NUSTRA PROMO <strong>INVITA AMIGOS<br> ¡LLAMA YA PARA CONOCER LA DINÁMICA!</strong></p>
            </div>
            <div class="hidden-xs hidden-sm col-md-12 col-lg-12 text-center top-20 text-shadow-white"><p>* APLICA RESCTRICCIONES *</p></div>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="hidden-md hidden-lg p-content-3">
        <div class="container visible-xs visible-sm">
            <div class="col-xs-12 text-center">
                <h2 class="t-white"><strong>SALTO TÁNDEM <br> ALTURA PREMIUM</strong></h2>
                <h2 class="p-bg-black t-white">17 MIL <br> PIES SNM</h2>
                <div class="p-star"><img src="{{ asset('newlanding/images/promo/reales.png') }}" class="img-responsive" alt="17 mil pies snm"></div>
                <p class="t-white">CÓDIGO DE PROMOCIÓN: TC</p>
                <div class="clearfix"></div>
                <div class="t-orange t-stroke p-price"><h1><strong>$2,600</strong></h1></div>
                <div><a href="https://reservaparacaidismo.com/1/salto" class="t-red"><h4><strong>RESERVAR AHORA</strong></h4></a></div>
            </div>
            <div class="col-xs-12 text-center"><p>Y PUEDES REDUCIR EL PRECIO DE TU SALTO HASTA EN $1,000 CON NUSTRA PROMO <strong>INVITA AMIGOS<br> ¡LLAMA YA PARA CONOCER LA DINÁMICA!</strong></p></div>
            <!-- <div class="col-xs-12">
              <div class="bg_group">
                <p class="group"><strong>¿ESTAS <br> ORGANIZANDO <br> UN GRUPO?<br>¡LLÁMANOS!</strong></p>
              </div>
            </div> -->
            <div class="col-xs-12 text-center top-20 text-shadow-white"><p>* APLICA RESCTRICCIONES *</p></div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="p-bg-section-3 container">
        <div class="col-md-7 col-sm-8 col-lg-7 col-xs-12 bottom_20">
            <div class="clearfix item bg-gray">
                <div class="col-md-6"><img src="{{ asset('newlanding/images/promo/zona.png') }}" alt="" class="img-responsive center-block"></div>
                <div class="col-md-6">
                    <h4><strong>¡Zona totalmente certificada!</strong></h4>
                    <p>Certificaciones por parte de USPA, FAA, CODEME.</p>
                    <p><a href="http://uspa.org/Drop-Zone-Locator/country/MX" class="t-orange">Ver más</a></p>
                </div>
            </div>
            <div class="clearfix item bg-blue">
                <div class="col-md-6">
                    <h4><strong>Los mejores aviones</strong></h4>
                    <p>Twin Otter y Gran Caravan con capacidad hasta 23 personas</p>
                    <p><a href="https://skydivecuautla.com/instalaciones/aviones" class="t-orange">Ver más</a></p>
                </div>
                <div class="col-md-6"><img src="{{ asset('newlanding/images/promo/aviones.png') }}" alt="" class="img-responsive center-block"></div>
            </div>
            <div class="clearfix item bg-gray">
                <div class="col-md-6"><img src="{{ asset('newlanding/images/promo/university.png') }}" alt="" class="img-responsive center-block"></div>
                <div class="col-md-6">
                    <h4><strong>Skydive University</strong></h4>
                    <p>La mejor escuela de paracaidismo en el mundo. ¡Te convertimos en paracaidista y obtienes tu licencia y validez internacional!</p>
                    <p><a href="https://skydivecuautla.com/newlanding/Landing-Page1.5.png" class="t-orange">Ver más</a></p>
                </div>
            </div>
            <div class="clearfix item bg-blue">
                <div class="col-md-6">
                    <h4><strong>Instructores certificados internacionalmente</strong></h4>
                    <p>Certificados por USPA (Organización mundial de paracaidismo) y equipo de primera</p>
                    <p><a href="https://skydivecuautla.com/instalaciones/staff" class="t-orange">Ver más</a></p>
                </div>
                <div class="col-md-6"><img src="{{ asset('newlanding/images/promo/instructores.png') }}" alt="" class="img-responsive center-block"></div>
            </div>
        </div>
        <div class="col-md-5 col-sm-4 col-lg-5 col-xs-12">
            <div class="text-center t-blue">
                <h2><strong>¿QUIERES SABER CÓMO SERÁ TU PRIMER SALTO TÁNDEM?</strong></h2>
            </div>
            <p><a href="https://skydivecuautla.com/primer-salto" class="pull-right t-orange">CLICK AQUÍ</a></p>
            <div class="clearfix"></div>
            <blockquote>
                <p><strong>¡El mejor ambiente de paracaidismo! </strong>Y cerca de lugares turísticos fantásticos para pasar el resto del día con amigos y/o familia</p>
            </blockquote>
            <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m10!1m3!1d598233.0155566792!2d-98.8943845!3d18.7062753!2m1!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ce66c454310a15%3A0xf47ad91badb2b47c!2sSkydive+Cuautla!5e0!3m2!1ses-419!2smx!4v1486952013460" width="100%" height="300" frameborder="0" style="border:0" allowfullscreen ></iframe>
            <div class="clearfix"></div>
            <div class="text-center section_social">
                <a href="https://www.instagram.com/skydivecuautla/" target="blank" class="instagram"><i class="fa fa-instagram fa-3x fa-fw"></i></a>
                <a href="https://www.facebook.com/SkydiveCuautla" target="blank" class="facebook"><i class="fa fa-facebook-official fa-3x fa-fw"></i></a>
                <a href="https://www.youtube.com/user/THEskydivecuautla" target="blank" class="youtube"><i class="fa fa-youtube-play fa-3x fa-fw"></i></a>
            </div>
        </div>
    </div>

    <script src="https://skydivecuautla.com/js/vendors.js"></script>

@endsection

@section('customscripts')
    <link rel='stylesheet' id='promo-css' href='{{asset('newlanding/css/promo.css')}}'>
    <style>
        /*
         * Otra Vez La Cagaste
         */
        @media(min-width: 768px){
            .modal-dialog {
                width: 900px;
                margin: 0 auto !important;
            }
        }
        .modal-body{
            padding: 0;
        }

        .row{
            margin:0;
        }
        /*
        *
        */
        .wrap-polygons {
            background-image: url('{{ asset('img/background_main_pto_alternative.jpg') }}');
            background-position: left bottom;
            background-repeat: no-repeat;

            animation: animatedBackgroundUpDown 30s linear infinite;

        }

        @keyframes animatedBackgroundUpDown {
            from { background-position: 0 0; }
            to { background-position: 0 100%; }
        }


        @keyframes animatedBackgroundDownUp {
            from { background-position: 0 100%; }
            to { background-position: 0 0; }
        }

        #animate-area   {
            background-image: url('{{ asset('img/bg_moving_clouds_1500x600.png') }}');
            background-repeat: no-repeat;
            background-position: 0px 0px;

            animation: animatedBackgroundDownUp 20s linear infinite;
        }


        /**
            La Cagas
        **/

        .white {
            color: white !important;
            text-shadow: 2px 2px black;
            font-weight: bold;
        }
        h1.head-title {
            color: white !important;
            font-weight: bolder;
            font-size: 3em;
            text-shadow: 1px 2px black !important;
            font-family: Arial !important;
            margin-bottom: 0px;
        }

        h2.head-title{
            color: white;
            font-size: 1.5em;
            font-weight: bold;
        }

        h2.head-title span.cuautla {
            color: #0099da;
            font-size: 1.3em;
        }
        h2.head-title span.puebla {
            color: #e73c3c;
            font-size: 1.3em;
        }
        #header-full .secondary-color{
            color: white;
            font-weight: bold;
        }

        #header-full p {
            font-weight: bolder;
            font-size: 1em;
            text-shadow: 1px 2px 2px rgba(0, 0, 0, 0.75)
        }

        @media (min-width: 1200px){
            .header-full-icons .icon-ar.icon-ar-xl-lg {
                width: 30px;
                height: 30px;
                font-size: 17px;
                line-height: 1.8;
            }

        }

        @media (min-width: 1024px) {
            .hidden-md{
                display: none;
                visibility: hidden;
            }
        }

        @media (max-width: 1024px){
            a.feature-icon {
                width: 100%;
            }

            .hidden-sm{
                display: none;
                visibility: hidden;
            }
        }

        .orange {
            color: rgb(223, 91, 12) !important;
            font-weight: bold !important;
            font-size: 1.7em !important;
            text-shadow: 1px 1px 1px black !important;
        }

        .blue {
            color: #0099da !important;
            font-weight: bold !important;
            font-size: 1.8em !important;
        }

        ul li span {
            font-size: 0.8em;
        }

        .text-hidden{
            font-weight: normal !important;
        }

        div.text-main{
            border-bottom: dashed;
            border-width: 0.5px;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }

        .mas ,.menos{
            cursor: pointer;
        }

        div.text-main div i {
            cursor:pointer;
        }

        div.text-main div i:hover {
            color: #0099da;
        }

        .img-link {
            opacity: 0.7;
        }

        .img-link:hover {
            opacity: 1;
        }

        .text-bold {
            font-size: 1.4em !important;
        }
    </style>

    <script>
        $(function(){
            $('#myModal').modal('show');
        });
    </script>
@endsection