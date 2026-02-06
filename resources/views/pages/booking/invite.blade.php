@extends('layouts.invite')

@section('title', 'Referidos - Invitación')

@section('customscripts')
  <link href="{{ asset('referrals/tandem/css/custom.css') }}" rel="stylesheet" title="default">
  <link href="{{ asset('referrals/tandem/css/structure.css') }}" rel="stylesheet" title="default">
  <script src="https://use.fontawesome.com/99cfb17603.js"></script>

@stop

@section('content')
  <header class="main-header no-margin-bottom" style="background-color: darkgray;">
    <div class="container">
      <h1 class="page-title text-center">Invitación para saltar en Paracaídas</h1>
    </div>
  </header>

  <div id="Content">
    <div class="content_wrapper clearfix">
      <div class="sections_group">
        <div class="entry-content">
          <div class="section center" data-stellar-background-ratio="0.5">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one">
                  <h3 class="text-uppercase text-black-ct"><strong>{{ $ref->org_name }} te invita a saltar en paracaídas en:</strong></h3>
                  @if($ref->dropzone->id == 1)
                    <img class="center-block img-responsive img-invite" src="{{ asset('img/logos/cuautla/logo_square_cuautla.png') }}" alt="Logo">
                  @elseif($ref->dropzone->id == 2)
                    <img class="center-block img-responsive img-invite" src="{{ asset('img/logos/puebla/logo_square_puebla.png') }}" alt="Logo">
                  @elseif($ref->dropzone->id == 3)
                    <img class="center-block img-responsive img-invite" src="{{ asset('img/logos/puerto/logo_square_puerto.png') }}" alt="Logo">
                  @endif

                  <h3 class="text-uppercase text-black-ct"><strong>¡Ven a vivir esta gran experiencia!</strong></h3>
                  <h6 class="text-uppercase text-black-ct " style="margin-top: 40px; margin-bottom: 10px;">
                    <strong>
                      Precio Regular <span style="text-decoration: line-through">$3,200 MXN</span>
                    </strong>
                  </h6>
                  <h3 class="text-uppercase text-blue-ct" style="margin: 0;">
                    <strong>
                      <a class="btn btn-success btn-lg" href="{{ route('online.step.one',[$ref->dropzone_id, $ref->code]) }}"
                         target="_blank">
                        @if ($budgetCustomPrice === null)
                          RESERVA AHORA ($ 2,600 MXN)     
                        @else
                          RESERVA AHORA ($ {{$budgetCustomPrice}} MXN)
                        @endif
                      </a>
                    </strong>
                  </h3>
                  <br />
                   <div class="column one column_column">
                    <iframe width="80%" height="400" src="https://www.youtube.com/embed/UYmzs3L21Bk?autoplay=1" frameborder="0" allowfullscreen ></iframe>
                  </div>
                  <div class="column one column_column">
                    <div class="column_attr ">
                      <a  href="{{ route('referral.tandem',[$ref->code]) }}" class="btn btn-primary text-uppercase" ><strong>Más información sobre el salto Tándem</strong></a>
                    </div>
                  </div>
                  <h6 class="text-uppercase text-black-ct " style="margin-top: 40px; margin-bottom: 10px;">
                    <strong>
                      Precio Regular <span style="text-decoration: line-through">$3,200 MXN</span>
                    </strong>
                  </h6>
                  <h3 class="text-uppercase text-blue-ct" style="margin: 0;">
                    <strong>
                      <a class="btn btn-success btn-lg" href="{{ route('online.step.one',[$ref->dropzone_id, $ref->code]) }}"
                         target="_blank">
                        @if ($budgetCustomPrice === null)
                          RESERVA AHORA ($ 2,600 MXN)     
                        @else
                          RESERVA AHORA ($ {{$budgetCustomPrice}} MXN)
                        @endif
                      </a>
                    </strong>
                  </h3>
                  
                  @if(false)
                    <h2 class="text-uppercase text-black-ct" style="margin-top: 0; color: #0099da;">
                    <strong>
                      HASTA POR SOLO ${{$ref->getJump()->online_deposit}} MXN
                    </strong>
                    </h2>
                    <p class="text-muted" style=" color: #0099da;">(Promoción "Invita Amigos")</p>
                    <p class="text-muted">Solo tienes que seguir los siguientes pasos:</p>
                  @endif
                 
                @if(false) 
                </div>
                <div class="column one-third column_list">
                  <div class="list_item lists_4 clearfix">
                    <div class="circle-custom">
                      1
                    </div>
                    <div class="list_right_custom">
                      Elige la <strong>fecha y hora</strong> de tu salto<sup><a href="#condiciones">1</a></sup>.
                    </div>
                  </div>
                </div>
                <div class="column one-third column_list">
                  <div class="list_item lists_4 clearfix">
                    <div class="circle-custom">
                      2
                    </div>
                    <div class="list_right_custom">
                      Reserva en este momento en línea con un pago de $1,000 MXN y obtén tu código
                      de reserva, el cual te dará acceso a una aplicación web<sup><a href="#condiciones">2</a></sup> para
                      invitar a tus amigos.
                    </div>
                  </div>
                </div>
                <div class="column one-third column_list">
                  <div class="list_item lists_4 clearfix">
                    <div class="circle-custom">
                      3
                    </div>
                    <div class="list_right_custom">
                      <div class="desc">
                        Invita a tus amigos desde la aplicación web (vía E-mail o Whatsapp) para que
                        aprovechen esta misma <strong>promoción por un tiempo limitado<sup><a href="#condiciones">3</a></sup></strong>.
                      </div>
                    </div>
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>

          @if(false)
          <div class="section center full-width">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one">
                  <div class="section_no_hover">
                    <h4>
                      Por cada reservación en línea realizada desde tu invitación.
                      recibirás una bonificación de <span style="color: white;font-weight: bold">$400 MXN</span> a tu salto<sup><a href="#condiciones"  style="color: white;">4</a></sup>.
                    </h4>
                    <h4>
                      Si logras {{ floor(($ref->getJump()->regular_price-$ref->getJump()->online_deposit)/$ref->promotion->promo_amount) }}
                      reservaciones en línea de tus amigos, tu salto costará <span style="color: white;font-weight: bold">$1,000.00 MXN</span>
                      <br>
                      <strong>¡Solamente tu depósito!</strong>
                    </h4>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="section center">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one">
                  <h4 class="text-uppercase text-blue-ct" style="text-decoration: underline;">
                    <strong>
                      <a href="{{ route('online.step.one',[$ref->dropzone_id, $ref->code]) }}">
                        ¡Reserva en Línea esta promoción!
                      </a>
                    </strong>
                  </h4>
                  <p>Fecha límite para aceptar esta invitación {{ $ref->jump_date->subDays(5)->format('d-m-Y') }}
                    o agotar la disponibilidad.</p>
                  <!--<p>Invitación válida para
                    {{ floor($ref->getReservationDiff()/$ref->promotion->promo_amount) }}
                    personas.</p>-->
                  <p>Acepta la invitación de {{ $ref->org_name }}
                    <!--(Solamente { floor($ref->getReservationDiff()/$ref->promotion->promo_amount) }} lugares disponibles )-->
                    y atrévete a tener una de las mejores experiencias de tu vida.</p>
                  <p>Aprovecha esta promoción ¡YA!</p>
                  <p style="color: red;font-weight: bold;">Una vez que realices tu reservación tendrás acceso a un panel de control,
                    desde donde podrás invitar (vía E-mail o Whatsapp) y además ver qué amigos han aceptado tu invitación.</p>
                </div>
                <div class="column one column_column">
                  <div class="column_attr ">
                    <a class="btn btn-reserve btn-default btn-lg" href="{{ route('online.step.one',[$ref->dropzone_id, $ref->code]) }}" target="_blank"><span class="button_label">¡Reserva Ahora!</span></a>
                  </div>
                </div>
                <div class="column one column_column">
                  <div class="column_attr ">
                    <p>Más información sobre el salto Tándem: <a target="_blank" href="{{ route('referral.tandem',[$ref->code]) }}">Click Aquí</a></p>
                  </div>
                </div>
                <div id="condiciones" class="column one column_column">
                  <div class="column_attr text-notes text-left">
                    <p><span>1.</span> Tu salto puede ser programado hasta
                      {{ \Carbon\Carbon::now()->addMonths(6)->format('d-m-Y') }} como fecha límite.
                      Te recomendamos que reserves en línea ahora y elijas una fecha de salto que te permita enviar
                      invitaciones y logres que tus amigos reserven en línea a tiempo.
                      <small>Recomendamos de 2 a 3 semanas a partir de hoy.</small>
                    </p>
                    <p><span>2.</span>
                      Solo mendiante esta aplicación web podrás invitar a tus amigos (vía E-mail o Whatsapp) y
                      monitorear el estado de tu reserva, podrás ver quiénes han realizado su reservación en línea
                      y cuanto es tu saldo pendiente.
                      Es importante que indiques a tus amigos que deben reservar en línea desde tu invitación
                      para que se haga válido el abono a tu cuenta.
                    </p>
                    <p><span>3.</span>
                      Reserva en línea antes del {{ \Carbon\Carbon::parse($ref->promotion->is_active_to)->format('d-m-Y') }}
                      para que puedas invitar amigos hasta una semana antes de la fecha de tu salto.
                      La promoción "Invita Amigos" vigente el
                      {{ \Carbon\Carbon::parse($ref->promotion->is_active_to)->format('d-m-Y') }}.

                    </p>
                    <p><span>4.</span> El precio del salto es ${{ $ref->getJump()->regular_price }} MXN, la diferencia
                      deberá ser pagada el día de tu salto; por cada amigo que reserve y deposite hasta 1 semana antes de la fecha de tu salto,
                      te abonaremos ${{ $ref->promotion->promo_amount }}.00 MXN a lo restante por pagar, es decir, si
                      {{ floor(($ref->getJump()->regular_price-$ref->getJump()->online_deposit)/$ref->promotion->promo_amount) }}
                      amigos reservan y depositan,
                      ya no tendrás que pagar más por tu salto. </p>
                  </div>
                  <div class="column_attr ">
                    <p class="text-danger">Promoción "Invita Amigos" válida al
                      {{ \Carbon\Carbon::parse($ref->promotion->is_active_to)->format('d-m-Y') }}
                      o hasta agotar disponibilidad.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
  <div style="min-height: 60px"></div>

@endsection

@section('footer-data')
  @if($ref->dropzone->id == 1)
    <a href="http://www.skydivecuautla.com">Skydive Cuautla</a>.
  @elseif($ref->dropzone->id == 2)
    <a href="http://www.skydivepuebla.com">Skydive Puebla</a>.
  @elseif($ref->dropzone->id == 3)
    <a href="http://www.skydivepuertoescondido.com">Skydive Puerto Escondido</a>.
  @endif
@stop
