@extends('layouts.invite')

@section('meta-tags')
  <title>Invitación Completada | Skydive Cuautla</title>
  <meta name="description" content="Esta reservación fue completada satisfactoriamente.">
@stop

@section('extra-css')
  <link href="{{ asset('referrals/tandem/css/custom.css') }}" rel="stylesheet" title="default">
  <link href="{{ asset('referrals/tandem/css/structure.css') }}" rel="stylesheet" title="default">
  <script src="https://use.fontawesome.com/99cfb17603.js"></script>
@stop

@section('content')
  <header class="main-header no-margin-bottom" style="background-color: darkgray;">
    <div class="container">
      <h1 class="page-title">Objetivo Cumplido</h1>
    </div>
  </header>
  <div id="Content">
    <div class="content_wrapper clearfix">
      <div class="sections_group">
        <div class="entry-content">
          <div class="section center">
            <div class="column one column column">
                @if($ref->dropzone->id == 1)
                  <img src="{{ asset('img/logos/cuautla/logo_square_cuautla.png') }}" alt="logo_cuautla" class="img-responsive center-block img_logo_expired">
                @elseif($ref->dropzone->id == 2)
                  <img src="{{ asset('img/logos/puebla/logo_square_puebla.png') }}" alt="logo_cuautla" class="img-responsive center-block img_logo_expired">
                @elseif($ref->dropzone->id == 3)
                  <img src="{{ asset('img/logos/cuautla/logo_square_cuautla.png') }}" alt="logo_cuautla" class="img-responsive center-block img_logo_expired">
                @endif
                <h2 class="text-red-ct text-bold">¡OBJETIVO CUMPLIDO!</h2>
              <h3 class="text-black-ct">Gracias a sus amigos, {{ $ref->org_name }} logró el objetivo que se propuso.</h3>
            </div>
          </div>
          <div class="section full-width center">
            <div class="section_wrapper clearfix">
              <div class="column one">
                <div class="section_no_hover_blue">
                  <h4>¿Te interesa conocer más sobre nuestras promociones?</h4>
                  <h4 class="text-bold">¡Contáctanos!</h4>
                </div>
              </div>
            </div>
          </div>
          <div class="section center">
            <div class="section_wrapper clearfix">
              <div class="col-xs-12 col-md-offset-4 col-md-4" id="dltd">
                <dl>
                  <dt>
                      <span class="fa fa-phone" aria-hidden="true"> </span>
                  </dt>
                  <dd>
                    <h3 class="text-left text-black-ct"> 01 800 SKYDIVE <br> +52 (55) 55178529</h3>
                  </dd>
                  <dt>
                    <span class="fa fa-whatsapp"> </span>
                  </dt>
                  <dd>
                    <h3 class="text-left text-black-ct">(55) 4236 4655</h3>
                  </dd>
                  <dt>
                    <span class="fa fa-globe"> </span>
                  </dt>
                  @if($ref->dropzone->id == 1)
                    <dd>
                      <a href="https://www.skydivecuautla.com"><h3 class="text-left text-black-ct">www.SkydiveCuautla.com</h3></a>
                    </dd>
                    <dt>
                      <span class="fa fa-envelope" aria-hidden="true"> </span>
                    </dt>
                    <dd>
                      <h3 class="text-left text-black-ct">info@skydivecuautla.com</h3>
                    </dd>
                  @elseif($ref->dropzone->id == 2)
                    <dd>
                      <a href="https://www.skydivepuebla.com"><h3 class="text-left text-black-ct">www.SkydivePuebla.com</h3></a>
                    </dd>
                    <dt>
                      <span class="fa fa-envelope" aria-hidden="true"> </span>
                    </dt>
                    <dd>
                      <h3 class="text-left text-black-ct">info@skydivecuautla.com</h3>
                    </dd>
                  @elseif($ref->dropzone->id == 3)
                    <dd>
                      <a href="https://www.skydivepuertoescondido.com"><h3 class="text-left text-black-ct">www.SkydivePuertoEscondido.com</h3></a>
                    </dd>
                    <dt>
                      <span class="fa fa-envelope" aria-hidden="true"> </span>
                    </dt>
                    <dd>
                      <h3 class="text-left text-black-ct">info@skydivecuautla.com</h3>
                    </dd>
                  @endif

                </dl>
              </div>
              <div class="column one column-column">
                <hr>
                Más información sobre el salto tándem: <a href="{{ route('referral.tandem',[$ref->code]) }}">Click aquí</a>
                <hr>
                <a href="">Aviso de Privacidad</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div style="min-height: 60px"></div>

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
