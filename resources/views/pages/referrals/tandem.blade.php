
@extends('layouts.main')

@section('title', 'Acerca del Salto Tandem')

@section('content')
    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">Acerca del Salto Tandem</h1>
        </div>
    </header>

    <div class="container">
        <hr class="dotted">
        <div class="row">
            <div class="col-md-8 col-md-offset-2 text-center">
                <div class="row margin-bottom">
                    <div class="col-xs-12">
                        <!--
                        <h3>
                            Misión:
                        </h3>
                        <h3>
                            Fomentar y difundir el paracaidismo deportivo nacional a niveles competitivos y proyectarlo internacionalmente
                        </h3>
                        <h2>
                            ¡Atrevete a vivir una experiencia única!
                        </h2>
                        <hr class="dotted">
                        <p>
                            60 segundos de caída libre a 200 Km/h desde 17.000 pies snm (sobre el nivel del mar),
                            después diviértete de 5 a 7 minutos en tu vuelo con paracaídas mientras disfrutas de la vista
                            que Skydive Cuautla tiene para tí.
                        </p>
                        <p>
                            Skydive Cuautla tiene a los mejores instructores del país certificados internacionalmente por
                            USPA (United States Parachuting Association) con miles de saltos listos para que tengas una
                            de las mejores experiencias de tu vida. Además de la caída libre, te enseñarán a volar con ellos tu paracaídas.
                        </p>
                        <p>
                            Skydive Cuautla es la única zona en México que promueve el paracaidismo como deporte, por ello
                            y la única autorizada por instituciones a nivel mundial. Si te gustaría seguir con tu curso
                            de paracaidismo, para obtener tu licencia, hazle saber a tu instructor y con gusto podrá informarte.
                        </p>
                        <hr class="dotted">-->
                        <p>
                            En <span>Grupo Centro deportivo de paracaidismo Cuautla</span> tenemos las mejores zonas de paracaidismo de
                            todo México, contamos con un record perfecto en seguridad; nuestras
                            <a href="https://skydivecuautla.com/instalaciones/aviones">aeronaves</a>,
                            <a href="https://skydivecuautla.com/instalaciones/staff">instructores</a>,
                            <a href="https://skydivecuautla.com/instalaciones/zona-de-salto">equipos</a>,
                            procedimientos y métodos son los mejores en el deporte del paracaidismo, te lo podemos
                            <a href="https://www.facebook.com/pg/SkydiveCuautla/reviews/">probar</a>! ya que nos basamos
                            en estándares establecidos por la ANPAD, <a href="http://uspa.org/Drop-Zone-Locator/country/MX">USPA</a> e IPC máximas autoridades
                            en el deporte a nivel nacional y mundial.
                        </p>
                        <p class="text-highlight-blue">
                            Como tu seguridad es nuestra principal prioridad, para lograr estándares altos, no escatimamos
                            en mantenimiento de aviones, equipos, capacitación de instructores y personal de apoyo, lo cual
                            puedes comprobar con las bitácoras de vuelo y podrás verificar licencias de instructores
                        </p>
                        <p class="text-highlight">
                            Recuerda que no estas comprando cacahuates, es tu vida la que estas poniendo en nuestras manos
                            y nuestro compromiso es que vamos a tener para ti los mejores aviones, los equipos más modernos
                            y seguros que hay en el mundo, la mejor zona de aterrizaje, los instructores más calificados,
                            la mejor atención y los programas de mantenimiento más estrictos. Para nosotros no existen los
                            genéricos todo lo que utilizamos es de primerísima calidad. ¿Cuánto vale tu vida?..... Tú decides!
                        </p>
                    </div>
                </div>

                <div class="row margin-bottom">
                    <div class="col-md-8 col-md-offset-2 col-xs-12">
                        <div class="wrap-video">
                            <div class="video" style="box-shadow: 10px 10px 5px rgba(41, 41, 41, 0.93);">
                                <iframe src="https://www.youtube.com/embed/videoseries?list=PLQs7lrjyTTlGH1tb1V61pGldBXKohUdkb&autoplay=0&controls=1&disabled=1&loop=1&enablejsapi=1&html5=1" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
                <div class="row margin-bottom">
                    <div class="col-lg-12">
                        <a href="{{ route('online.step.zero') }}" class="btn btn-flat btn-block btn-success">
                            ¡Reserva Ya!
                        </a>
                    </div>
                </div>
                <div class="row margin-bottom">
                    <div class="col-xs-12">
                        <p>
                            Nos enfocamos en ser los más profesionales y en brindarte el mejor servicio y la confianza
                            para realizar lo desconocido y transformarlo en algo emocionante.
                        </p>
                        <p>
                            En tu Salto Tandem iras acompañado por un instructor certificado quien te instruirá en cada
                            momento. El Salto Tandem es el método de entrenamiento más importante para aquellos que lo
                            hacen por primera vez, pues este deporte se ha hecho accesible para millones de personas
                            alrededor del mundo.
                        </p>
                        <p>
                            Un salto tandem a 17 mil pies de altura snm en <span>Skydive Cuautla</span>, con un minuto
                            aproximado de caída libre, es el salto de mayor altura que se hace en México, con los
                            aviones más grandes y los equipos más seguros, nuestros instructores, todos ellos
                            profesionales, te darán toda la seguridad para hacer realidad la emoción de <b>saltar en
                            paracaídas</b>, <span class="red">que es lo más excitante que podrás hacer en tu vida con la ropa puesta!</span>.
                        </p>
                    </div>
                </div>
                <div class="row margin-bottom">
                    <div class="col-md-8 col-md-offset-2 col-xs-12">
                        <div class="wrap-video">
                            <div class="video" style="box-shadow: 10px 10px 5px rgba(41, 41, 41, 0.93);">
                                <iframe width="100%" height="" src="https://www.youtube.com/embed/XbSILsmiVN4" frameborder="0" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row margin-bottom">
                    <!-------->
                    <div class="col-xs-6 col-md-4 img-responsive">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg1">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_1.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive" >
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_1.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------->
                    <div class="col-xs-6 col-md-4">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg2">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_2.jpg') }}" alt="">
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_2.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------->
                    <div class="col-xs-6 col-md-4">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg3">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_3.jpg') }}" alt="">
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_3.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------->
                    <div class="col-xs-6 col-md-4">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg4">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_4.jpg') }}" alt="">
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_4.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row margin-bottom">
                    <div class="col-xs-12 text-justify">
                        <h3>¿Por qué saltar en Skydive Cuautla?</h3>
                        <ul>
                            <li>
                                Nuestra principal prioridad es tu seguridad
                            </li>

                            <ul>
                                <li>Record perfecto de seguridad.</li>
                                <li>Mantenimiento de aviones realizado en Estados Unidos en talleres autorizados y certificados por FAA.</li>
                                <li>Mantenimiento de equipos certificado por FAA y USPA.</li>
                                <li>Instructores Certificados anualmente por UPT, Skydive University y USPA.</li>
                                <li>Somos una zona certificada, nuestros estándares de seguridad son los más altos en la industria a nivel mundial avalado por la ANPAD, USPA y por la IPC.</li>
                                <li>80,000m2 de área diseñada exclusivamente para aterrizaje.</li>
                            </ul>

                            <li style="color: red;">Así como los pilotos están limitados a un cierto número de horas de
                                vuelo, nuestros instructores están limitados a un numero de saltos por día para evitar
                                fatigas que puedan provocar accidentes o poner en riesgo tu seguridad</li>
                            <li>No tiramos gente de los aviones, nosotros compartimos la experiencia del vuelo y
                                te enseñamos a volar, es por eso que nuestros instructores y coaches no solo están
                                mundialmente certificados sino que varios de ellos tienen records nacionales y mundiales.</li>
                        </ul>
                    </div>
                    <div class="col-xs-12">
                        <h4 style="color: #0a9200">
                            En la zona de salto disfrutaras de un ambiente exclusivo, sano y familiar
                        </h4>
                        <h4 style="color: #0a9200">
                            La calidad de servicio nos distingue como uno de los mejores anfitriones a nivel mundial
                        </h4>
                        <h4 style="color: #0a9200">
                            Se parte de nuestra gran familia
                        </h4>
                    </div>
                </div>
                <div class="row margin-bottom">
                    <div class="col-lg-12">
                        <a href="{{ route('online.step.zero') }}" class="btn btn-flat btn-block btn-success">
                            ¡Reserva Ya!
                        </a>
                    </div>
                </div>

                <div class="row margin-bottom">
                    <div class="col-xs-12 text-justify">
                        <h3>Actividades nacionales e internacionales</h3>
                        <ul>
                            <li>
                                Somos sede de los eventos más importantes de paracaidismo, records nacionales, boogies, camps, cursos y competencias a nivel nacional.
                            </li>
                            <li>
                                Hemos preparado paracaidistas que han logrado obtener records mundiales
                            </li>
                            <li>
                                Si no sabes saltar te enseñamos y si ya eres paracaidista te convertimos en campeón.
                            </li>
                            <li>
                                Organizamos eventos clasificados como los mejores a nivel mundial en donde participan paracaidistas de muchos países y campeones mundiales.
                            </li>
                            <li>
                                Te podemos enseñar las diferentes disciplinas que hay en el deporte:
                            </li>
                            <ul>
                                <li>Wingsuit – Traje de ardilla</li>
                                <li>Formación de estrellas</li>
                                <li>Freefly</li>
                                <li>Freestyle</li>
                                <li>Sit fly</li>
                                <li>Vuelo de copas</li>
                                <li>Swooping</li>
                                <li>Precisión a la marca</li>

                            </ul>
                        </ul>
                    </div>
                    <div class="col-xs-12 col-md-8 col-md-offset-2">
                        <h4 style="color: red">
                            ¿VIDEO?
                        </h4>
                    </div>

                    <div class="col-xs-12">
                        <h3>
                            Skydive es el nombre del deporte, <span>Grupo Centro de Paracaidismo Cuautla</span> es el único centro
                            de instrucción certificado en todos sus aspectos, Aviones, Pista, Equipos e instructores
                            y métodos de enseñanza.
                        </h3>
                    </div>

                    <div class="col-xs-12">
                        <p>
                            El paracaidismo es un deporte en el que está involucrada la velocidad donde saltas de un avión
                            en pleno vuelo, equipos que tienen que estar en un estado óptimo, y eso implica que hay un mayor
                            costo en mantenimiento de aviones, equipo, certificación y capacitación de instructores y
                            personal de apoyo, etc.
                        </p>

                    </div>
                    <div class="col-xs-12">
                        <p>
                            Quizá encuentres zonas que te vendan más barato, pero tú tienes que preguntarte ¿por qué?
                            Por eso las zonas de salto más seguras del mundo invierten lo necesario para dar un
                            servicio de calidad.
                        </p>

                    </div>
                    <div class="col-xs-12">
                        <h4>Comparación con otras zonas de salto certificadas USPA en el mundo:</h4>
                        <table class="table table-striped">
                            <tr>
                                <td>Skydive Chicago</td>
                                <td>$ 239.00 USD</td>
                            </tr>
                            <tr>
                                <td>Skydive Puerto Vallarta</td>
                                <td>$ 249.00 USD</td>
                            </tr>
                            <tr>
                                <td>Skydive Dubai</td>
                                <td>‎€ 345.00 EUR</td>
                            </tr>
                            <tr>
                                <td>Skydive Spaceland</td>
                                <td>$ 219.00 USD</td>
                            </tr>

                            <tr>
                                <td>Skydive Arizona</td>
                                <td>$ - USD</td>
                            </tr>

                            <tr>
                                <td>Japón?</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Hawái?</td>
                                <td></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-xs-12">
                        <h2 style="color: #0a9200;">Cuando se trata de tu vida tú decides!!!</h2>
                    </div>
                </div>
                <div class="row margin-bottom">
                    <div class="col-lg-12">
                        <a href="{{ route('online.step.zero') }}" class="btn btn-flat btn-block btn-success">
                            ¡Reserva Ya!
                        </a>
                    </div>
                </div>






            </div>
        </div>

    </div>
    <div style="min-height: 200px"></div>

    <style>
        h3,h4{
            color: black;
        }


        .text-highlight-blue {
            font-weight: bold;
            color: #0099da;
       }
        .text-highlight {
            font-weight: bold;
        }

        span {
            font-weight: bold;
            color: #0099da;
        }
        span.red {
            font-weight: bold;
            color: red;
        }
    </style>
@endsection
