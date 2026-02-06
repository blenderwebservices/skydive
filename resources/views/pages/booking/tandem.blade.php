@extends('layouts.tandem')

@section('meta-tags')
  <title>Acerca del Salto Tandem | Skydive Cuautla</title>
  <meta name="description" content="Vive el salto en paracaídas más seguro en Skydive Cuautla, saltarás con un instructor certificado, desde un avión especificamente adaptado para este deporte extremo">
@stop

@section('extra-css')

@stop

@section('tandem-header')
  <div class="container">
    <div class="header-full-title" >
      <h1 class="animated fadeInRight">
        @if($ref->dropzone->id == 1)
          <a href="http://www.skydivecuautla.com">Skydive <span> Cuautla</span>
        @elseif($ref->dropzone->id == 2)
          <a href="http://www.skydivepuebla.com">Skydive <span> Puebla</span>
        @elseif($ref->dropzone->id == 3)
          <a href="http://www.skydivepuertoescondido.com">Skydive <span> Puerto Escondido</span>
        @endif
        </a>
      </h1>
      <p class="animated fadeInRight" style="font-family: Alien">
        <phone>01-800<span style="color: #0099da;"> SKYDIVE</span></phone>
        / <a href="tel:+525555178529">+52 (55) 5517<span style="color: #0099da;">.8529</span></a>
      </p>
    </div>
    <nav class="top-nav">
      <ul class="top-nav-social hidden-sm">
        <li><a href="https://twitter.com/skydivecuautla" class="animated fadeIn animation-delay-7 twitter"><i class="fa fa-twitter"></i></a></li>
        <li><a href="https://www.facebook.com/SkydiveCuautla" class="animated fadeIn animation-delay-8 facebook"><i class="fa fa-facebook"></i></a></li>
        <li><a href="https://www.instagram.com/skydivecuautla/" class="animated fadeIn animation-delay-9 instagram"><i class="fa fa-instagram"></i></a></li>
        <li><a href="https://es.foursquare.com/v/skydive-cuautla/4bb141acf964a52084873ce3" class="animated fadeIn animation-delay-9 foursquare"><i class="fa fa-foursquare"></i></a></li>
        <li><a href="https://www.youtube.com/user/THEskydivecuautla" class="animated fadeIn animation-delay-9 youtube"><i class="fa fa-youtube"></i></a></li>
      </ul>
    </nav>
  </div> <!-- container -->
@stop

@section('content')
  <header class="td-main-header no-margin-bottom">
    <div class="container">
      <h1 class="page-title text-center">Acerca del Salto Tándem</h1>
    </div>
  </header>

  <div id="Content">
    <div class="content_wrapper clearfix">
      <div class="sections_group">
        <div class="entry-content">
          {{-- top --}}
          <div class="section full-width center" data-stellar-background-ratio="0.5" id="td-top">
            <div class="section_wrapper clearfix">
              <img class="img-responsive" src="{{ asset('referrals/tandem/img/tandem/td_07.jpg') }}" alt="salto_tandem">
            </div>
          </div>
          <div class="section center td-slogan">
            <div class="section_wrapper clearfix">
              <div class="column one-second column-column td-slogan-text">
                <h2>¡La mejor experiencia de tu vida!</h2>
              </div>
              <div class="column one-second column-column  td-slogan-img">
                @if($ref->dropzone->id == 1)
                  <img class="pull-right img-responsive" src="{{ asset('img/logos/cuautla/logo_square_cuautla.png') }}" alt="logo">
                @elseif($ref->dropzone->id == 2)
                  <img class="pull-right img-responsive" src="{{ asset('img/logos/puebla/logo_square_puebla.png') }}" alt="logo">
                @elseif($ref->dropzone->id == 3)
                  <img class="pull-right img-responsive" src="{{ asset('img/logos/puerto/logo_square_puerto.png') }}" alt="logo">
                @endif
              </div>
            </div>
            <div class="clearfix"></div>
          </div>
          {{-- end top --}}
          {{-- desc --}}
          <div class="section center">
            <div class="section_wrapper clearfix">
              <div class="column one td-subcom">
                <p class="text_justify">En <strong>Grupo Centro Deportivo de Paracaidismo Cuautla </strong> tenemos las mejores zonas de paracaidismo de todo México; contamos con un record perfecto de seguridad; nuestras aeronaves, instructores, equipos, procedimientos y métodos son los mejores en el deporte, ¡lo podemos comprobar! Ya que nos basamos en estándares establecidos por la ANPAD, USPA e IPC, máximas autoridades en el deporte a nivel nacional e internacional.</p>
              </div>
            </div>
          </div>
          <div class="section center flv_sections_26_b">
            <div class="section_wrapper clearfix">
              <div class="column one">
                <div class="td-dashed-bg">
                  <p class="text-justify td-dashed-text">Tu seguridad es nuestra principal prioridad, para lograr estándares altos nos escatimamos gastos en mantenimientos de aviones, equipos, capacitación a instructores y personal de apoyo; lo cual puedes comprobar en las bitácoras de vuelo y verificar las licencias de nuestros instructores.</p>
                </div>
              </div>
            </div>
          </div>
          {{-- end desc --}}

          {{-- img-content --}}
          <div class="section center">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one-third">
                  <img class="img-responsive" src="{{ asset('referrals/tandem/img/tandem/td_13_b.jpg') }}" alt="salto-tandem">
                </div>
                <div class="column two-third column-column">
                  <div class="padding_80">
                    <p class="column_attr text_justify">Recuerda que no estas comprando cacahuates, es tu vida la que estas poniendo en nuestras manos y nuestro compromiso es que vamos a tener para ti: los mejores aviones, los equipos más modernos y seguros que existen, la mejor zona de aterrizaje, los instructores más calificados, la mejor atención y los programas de mantenimiento más estrictos.</p>
                    <p class="column_attr">Para nosotros no existen los genéricos, todo lo que utilizamos es de primera calidad.</p>
                    <h2 class="themecolor">¿Cuánto vale tu vida? <br><strong>¡Tú decides!</strong></h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end img-content --}}
          {{-- video --}}
          <div class="section full-width center" id="td-video">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one column_video">
                  <div class="content_video">
                    <iframe class="scale-with-grid" width="700" height="420" src="https://www.youtube.com/embed/videoseries?list=PLQs7lrjyTTlGH1tb1V61pGldBXKohUdkb" frameborder="0" allowfullscreen></iframe>
                  </div>
                </div>
                <div class="column one">
                  <div class="column_attr flv_sections_6">
                    <h2><a href="#"><strong class="themecolor">¡RESERVA YA!</strong></a></h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end video --}}
          {{-- img-cloud --}}
          <div class="section center full-width flv_sections_23_b">
            <div class="section_wrapper clearfix">
              <div class="column one-third column-column text-content-white">
                <h3>Nos enfocamos en ser los más profesionales y en brindarle el mejor servicio y la confianza para realizar lo desconocido... <br> ¡y transformarlo en algo emocionante!</h3>
              </div>
            </div>
          </div>
          {{-- end img-cloud --}}
          {{-- img-content --}}
          <div class="section full-width center flv_sections_4">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one-second">
                  <div class="padding_80 text_justify padding-xs">
                    <p class="column_attr ">En tu salto tándem irás acompañado por un instructor certificado quien te instruirá en cada momento. El salto tándem es el método de entrenamiento más importante para aquellos que lo hacen por primera vez, haciendo que este deporte extremo sea accesible para millones de personas alrededor del mundo.</p>
                    @if($ref->dropzone->id == 1)
                      <p>El salto tándem a 17,000 pies de altura (sobre el nivel del mar) en
                        <span class="themecolor">Skydive Cuautla</span>, con aproximadamente 1 minuto de caída libre,
                        es el salto de mayor altura que se hace en México con los aviones más grandes y los
                        equipos más seguros; nuestros instructores (todos ellos profesionales),
                        te darán toda la seguridad para hacer realidad la experiencia de saltar
                        en paracaídas... </p>
                    @elseif($ref->dropzone->id == 2)
                      <p>El salto tándem a 15,000 pies de altura (sobre el nivel del mar) en
                        <span class="themecolor">Skydive Puebla</span>, con aproximadamente 40 segundos de caída libre,
                        contamos con los aviones más grandes y los
                        equipos más seguros; nuestros instructores (todos ellos profesionales),
                        te darán toda la seguridad para hacer realidad la experiencia de saltar
                        en paracaídas... </p>
                    @elseif($ref->dropzone->id == 3)
                      <p>El salto tándem a 13,000 pies de altura (sobre el nivel del mar) en
                        <span class="themecolor">Skydive Puerto Escondido</span>, con aproximadamente 1 minuto de caída libre,
                        contamos con los aviones más grandes y los
                        equipos más seguros; nuestros instructores (todos ellos profesionales),
                        te darán toda la seguridad para hacer realidad la experiencia de saltar
                        en paracaídas... </p>
                    @endif

                  </div>
                </div>
                <div class="column one-second">
                  <img class="img-responsive" src="{{ asset('referrals/tandem/img/tandem/td_02.jpg') }}" alt="salto-tandem">
                  <div class="td-slogan-inverse">
                    <h5>¡Lo más excitante que podrás hacer en tu vida con la ropa puesta!</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end img-content --}}
          {{-- slider --}}
          <div class="section center full-width flv_sections_25" id="contentslider">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one column_slider">
                  <!-- Slider Content -->
                  <div class="content_slider">
                    <ul class="content_slider_ul">
                      <li class="content_slider_li_1">
                        <a href="#"><img src="{{ asset('referrals/tandem/img/tandem/td_11.jpg') }}" class="scale-with-grid wp-post-image" alt="shortcodes_slider_1" />
                        </a>
                      </li>
                      <li class="content_slider_li_2">
                        <a href="#"><img src="{{ asset('referrals/tandem/img/tandem/td_01.jpg') }}" class="scale-with-grid wp-post-image" alt="shortcodes_slider_2" />
                        </a>
                      </li>
                      <li class="content_slider_li_4">
                        <a href="#"><img src="{{ asset('referrals/tandem/img/tandem/td_14.jpg') }}" class="scale-with-grid wp-post-image" alt="shortcodes_slider_4" />
                        </a>
                      </li>
                      <li class="content_slider_li_5">
                        <a href="#"><img src="{{ asset('referrals/tandem/img/tandem/td_10.jpg') }}" class="scale-with-grid wp-post-image" alt="shortcodes_slider_5" />
                        </a>
                      </li>
                      <li class="content_slider_li_6">
                        <a href="#"><img src="{{ asset('referrals/tandem/img/tandem/td_03.jpg') }}" class="scale-with-grid wp-post-image" alt="shortcodes_slider_6" />
                        </a>
                      </li>
                      <li class="content_slider_li_7">
                        <a href="#"><img src="{{ asset('referrals/tandem/img/tandem/td_04.jpg') }}" class="scale-with-grid wp-post-image" alt="shortcodes_slider_7" />
                        </a>
                      </li>
                    </ul><a class="button button_js slider_prev" href="#"><span class="button_icon"><i class="icon-left-open-big"></i></span></a><a class="button button_js slider_next" href="#"><span class="button_icon"><i class="icon-right-open-big"></i></span></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end slider --}}
          {{-- video-text --}}
          <div class="section full-width center flv_sections_25_b">
             <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one">
                  <div class="column_attr "><h3 class="themecolor"><strong>¡JUSTO ASÍ SERÁ TU PRIMER SALTO! <br> ÉCHALE UN VISTAZO</strong></h3></div>
                </div>
                <div class="column one column_video">
                  <div class="content_video">
                    <iframe  class="scale-with-grid" width="700" height="420"  src="https://www.youtube.com/embed/Re8MkehTICs" frameborder="0" allowfullscreen></iframe>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end video-text --}}
          {{-- back-img --}}
          <div class="section flv_sections_21_b">
            <div class="section_wrapper clearfix" id="td-lists">
              <div class="items_group clearfix">
                <div class="td-slogan-title">
                  @if($ref->dropzone->id == 1)
                    <h2>¿POR QUÉ SALTAR EN SKYDIVE CUAUTLA?</h2>
                  @elseif($ref->dropzone->id == 2)
                    <h2>¿POR QUÉ SALTAR EN SKYDIVE PUEBLA?</h2>
                  @elseif($ref->dropzone->id == 3)
                    <h2>¿POR QUÉ SALTAR EN SKYDIVE PUERTO ESCONDIDO?</h2>
                  @endif
                </div>
                <div class="column one-second column-column" >
                  <div class="column_attr">
                    <ul>
                      <li>
                        <strong>Nuestra principal prioridad es tu seguridad</strong>
                        <ul>
                          <li>Record perfecto de seguridad</li>
                          <li>Mantenimiento de aviones realizado en Estados Unidos en talleres autorizados y certificados por FAA</li>
                          <li>Mantenimiento de equipos certificado por FAA y USPA</li>
                          <li>Instructores certificados anualmente por UPT, Skydive University y USPA</li>
                          <li>Somo una zona certificada, nuestros estándares de seguridad son los más altos de la industria a nivel mundial, avalado por la ANPAD, USPA y por la IPC</li>
                          <li>80,000 m2 de área diseñada exclusivamente para aterrizaje</li>
                        </ul>
                      </li>
                      <li class="text-red-ct">Así como los pilotos están limitados a un cierto numero de horas de vuelo, nuestros instructores están limitados a un numero de saltos por día para evitar fatigas que pueden provocar accidentes o poner en riesgo tu seguridad.</li>
                    </ul>
                  </div>
                </div>
                <div class="column one-second column-column">
                  <div class="column_attr">
                    <ul>
                      <li>No tiramos gente de los aviones, nosotros compartimos la experiencia del vuelo y te enseñamos a volar, es por eso que nuestros instructores y coaches están mundialmente certificados, varios de ellos cuentan con records nacionales e internacionales.</li>
                      <li>Las casas productoras nos prefieren para filmación de comerciales, documentales, programas de tv y películas.</li>
                      <li>Debido a nuestra alta capacitación, experiencia y seguridad, ¡nosotros entrenamos a los equipos tácticos de las fuerzas armadas de México!</li>
                    </ul>
                  </div>
                </div>
                <div class="column one column-column">
                  <div class="column_attr">
                    <div class="text-red-ct center_block">
                      <p>En la zona de salto disfrutarás de un ambiente exclusivo, sano y familiar.</p>
                      <p>La calidad de servicio nos distingue como uno de los mejores anfitriones a nivel mundial.</p>
                      <p>¡Se parte de nuestra GRAN FAMILIA!</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end back-img --}}
          {{-- img-content --}}
          <div class="section full-width-md flv_sections_22_b">
            <div class="section_wrapper clearfix" id="lists">
              <div class="items_group clearfix">
                <div class="column one-second">
                  <div class="td-img-text">
                    <h4 class="td-text-up">ACTIVIDADES NACIONALES E INTERNACIONALES</h4>
                  </div>
                  {{-- <img class="img-responsive td-img-down" src="{{ asset('referrals/tandem/img/tandem/td_16.jpg') }}" alt="salto-tandem"> --}}
                </div>
                <div class="column one-second column_column">
                  <div class="column_attr td-list-a">
                    <ul>
                      <li>Somos sede de los eventos más importantes de paracaidismo, records nacionales, boogies, camps, cursos y competencias a nivel nacional</li>
                      <li>Hemos preparado paracaidistas que han logrado obtener records mundiales</li>
                      <li>Si no sabes saltar te enseñamos y si ya eres paracaidista, te convertimos en campeón</li>
                      <li>Organizamos eventos clasificados como los mejores a nivel mundial en donde participan paracaidistas de muchos países y campeones mundiales</li>
                      <li>
                        Te podemos enseñar las diferentes disciplinas que hay en el deporte:
                        <ul>
                          <li>Wingsuit (traje de ardilla)</li>
                          <li>Formación de estrellas</li>
                          <li>Freefly</li>
                          <li>Freestyle</li>
                          <li>Sit Fly</li>
                          <li>Vuelo de Copas</li>
                          <li>Swooping</li>
                          <li>Precisión a la marca</li>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end img-content --}}
          {{-- video --}}
          <div class="section full-width center" >
             <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one column_video">
                  <div class="content_video">
                    <iframe class="scale-with-grid" width="700" height="420" src="https://www.youtube.com/embed/YUQVCzlNc-U" frameborder="0" allowfullscreen></iframe>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end video --}}
          {{-- bottom --}}
          <div class="section center flv_sections_26_b">
            <div class="section_wrapper clearfix">
              <div class="column one">
                <div class="td-dashed-bg">
                  <p class="text-justify td-dashed-text">Skydive es el nombre del deporte; Grupo Centro Deportivo de Paracaidismo Cuautla, es el único centro de instrucción certificada en todos sus aspectos (aviones, pista, equipos, instructores y métodos de enseñanza).</p>
                </div>
              </div>
            </div>
          </div>
          <div class="section center">
            <div class="section_wrapper clearfix text_justify">
              <div class="column one-second column-column">
                <div class="column_attr">El paracaidismo es un deporte en el que está involucrada la velocidad donde saltas de un avión en pleno vuelo, por lo que los aviones y equipos tiene que estar en un estado óptimo, los instructores al 100% y sin carga excesiva de trabajo; eso implica que hay un mayor costo de mantenimiento de aviones, equipos, instructores, capacitación continua, personal de apoyo, etc.</div>
              </div>
              <div class="column one-second column-column">
                <div class="column_attr">
                  <p>Quizá encuentres zonas que te vendan más barato, pero tu tienes que preguntarte ¿por qué?</p>
                  <p>Por eso las zonas de salto más seguras del mundo invierten lo necesario para dar un servicio <strong>SEGURO Y DE CALIDAD </strong>. Aquí te presentamos una comparación con algunas de las mejores zonas de <strong>salto certificadas USPA</strong> en el mundo:</p>
                  <div class="td-lists-z">
                    <ul>
                      <li><a href="">Skydive Chicago</a> - 239 USD</li>
                      <li><a href="">Skydive Puerto Vallarta</a> - 249 USD</li>
                      <li><a href="">Skydive Dubai</a> - 345 EUR</li>
                      <li><a href="">Skydive Spaceland</a> - 219 USD</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- end bottom --}}
          {{-- button footer --}}
          <div class="section center">
            <div class="section_wrapper clearfix">
              <div class="column one column-column column-margin-50px">
                <div class="column_attr ">
                  <h2 class="themecolor"><strong>Cuando se trata de tu vida... ¡tú decides!</strong></h2>
                </div>
              </div>
              <div class="column one column-column">
                <div class="column_attr ">
                  <a class="btn btn-reserve btn-default btn-lg" href="{{ route('online.step.one',[$ref->dropzone_id, $ref->code]) }}" target="_blank"><span class="button_label">RESERVA YA</span></a>
                </div>
              </div>
            </div>
          </div>
          {{-- end button footer --}}

        </div>
      </div>
    </div>
  </div>

@stop

@section('extra-js')

@stop


@section('footer-data')
  @if($ref->dropzone->id == 1)
    <a href="http://www.skydivecuautla.com">Skydive Cuautla</a>.
  @elseif($ref->dropzone->id == 2)
    <a href="http://www.skydivepuebla.com">Skydive Puebla</a>.
  @elseif($ref->dropzone->id == 3)
    <a href="http://www.skydivepuertoescondido.com">Skydive Puerto Escondido</a>.
  @endif
@stop
