@extends('layouts.invite') @section('title', 'Referidos - Invitación') @section('extra-css')
<link href="{{ asset('referrals/tandem/css/custom.css') }}" rel="stylesheet" title="default" />
<link href="{{ asset('referrals/tandem/css/structure.css') }}" rel="stylesheet" title="default" />
<script src="https://use.fontawesome.com/99cfb17603.js"></script>
@stop @section('content')

<div id="Content">
  <div class="content_wrapper clearfix">
    <div class="sections_group">
      <div class="entry-content">
        <div class="section center">
          <div class="column one">
            <p class="text-black-ct">Tu amigo {{$ref->org_name}} saltará en paracaídas en:</p>
            @if($ref->dropzone->id == 1)
            <img
              class="center-block img-responsive img-invite"
              src="{{ asset('img/logos/cuautla/logo_square_cuautla.png') }}"
              alt="Logo"
            />
            @elseif($ref->dropzone->id == 2)
            <img
              class="center-block img-responsive img-invite"
              src="{{ asset('img/logos/puebla/logo_square_puebla.png') }}"
              alt="Logo"
            />
            @elseif($ref->dropzone->id == 3)
            <img
              class="center-block img-responsive img-invite"
              src="{{ asset('img/logos/puerto/logo_square_puerto.png') }}"
              alt="Logo"
            />
            @endif
            <h3 class="text-uppercase text-black-ct">
              <strong>¡Y TE HA INVITADO A QUE REALICES LA MISMA EXPERIENCIA!</strong>
            </h3>
            <div class="text-invcash">
              <p class="text-uppercase">Reserva en este momento</p>
              <h2>
                <strong
                  ><del
                    >$ {{ number_format($ref->getJump()->regular_price, 2, '.', ',') }}</del
                  ></strong
                >
              </h2>
              <p>Precio regular</p>
            </div>
          </div>
        </div>
        <div class="section full-width center">
          <div class="section_wrapper clearfix">
            <div class="column one">
              <div class="section_no_hover_red">
                <h4 class="text-bold">Paga ahora solo:</h4>
                <h2>
                  <strong>$ {{ number_format($budgetCustomPrice, 2, '.', ',') }}</strong>
                </h2>
                <h4>y elige tu fecha de salto <sup>1</sup></h4>
              </div>
            </div>
          </div>
        </div>
        <div class="section center td-subcom">
          <div class="section_wrapper clearfix">
            <div class="column one column-column">
              <div class="column_attr">
                <p>
                  <strong
                    >Disponibilidad a esta invitación:
                    {{ floor($ref->getReservationDiff()/$ref->promotion->promo_amount) }}
                    personas</strong
                  >
                </p>
                <p>
                  <strong class="text-primary"
                    >¡Acepta la invitación de {{$ref->org_name}} y obtén tus beneficios ya!</strong
                  >
                </p>
              </div>
            </div>
            <div class="column one column_column">
              <div class="column_attr ">
                <a
                  class="btn btn-reserve btn-default btn-lg"
                  href="{{ route('online.step.one',[$ref->dropzone_id, $ref->code]) }}"
                  target="_blank"
                  ><span class="button_label">¡Reserva Ahora!</span></a
                >
              </div>
            </div>
            <div class="column one column-column">
              <hr />
              Más información sobre el salto tándem:
              <a href="{{ route('referral.tandem',[$ref->code]) }}">Click aquí</a>
              <hr />
              <p class="text-xs">
                <sup>1</sup> Tu salto puede ser programado como fecha límite:
                {{ \Carbon\Carbon::now()->addMonths(6)->format('d-m-Y') }}
              </p>
              <a href="">Aviso de Privacidad</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div style="min-height: 60px"></div>

@stop @section('footer-data') @if($ref->dropzone->id == 1)
<a href="http://www.skydivecuautla.com">Skydive Cuautla</a>. @elseif($ref->dropzone->id == 2)
<a href="http://www.skydivepuebla.com">Skydive Puebla</a>. @elseif($ref->dropzone->id == 3)
<a href="http://www.skydivepuertoescondido.com">Skydive Puerto Escondido</a>. @endif @stop
