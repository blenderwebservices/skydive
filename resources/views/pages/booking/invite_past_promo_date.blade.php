@extends('layouts.invite')

@section('meta-tags')
  <title>Referidos: Invitación para salto en Paracaídas | Skydive Cuautla</title>
  <meta name="description" content="Esta reservación fue completada satisfactoriamente.">
@stop

@section('customscripts')
  <link href="{{ asset('referrals/tandem/css/custom.css') }}" rel="stylesheet" title="default">
  <link href="{{ asset('referrals/tandem/css/structure.css') }}" rel="stylesheet" title="default">
@stop

@section('content')
  <header class="main-header no-margin-bottom" style="background-color: darkgray;">
    <div class="container">
      <h1 class="page-title">Invitación 2 para saltar en Paracaídas</h1>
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
                  <h3>Tu amig@ {{ $ref->org_name }} saltará en paracaídas en:</h3>
                  @if($ref->dropzone->id == 1)
                    <img class="center-block img-responsive img-invite" src="{{ asset('img/logos/cuautla/logo_square_cuautla.png') }}"
                         alt="Logo">
                    <a href="https://www.skydivecuautla.com">www.skydivecuautla.com</a>
                  @elseif($ref->dropzone->id == 2)
                    <img class="center-block img-responsive img-invite" src="{{ asset('img/logos/puebla/logo_square_puebla.png') }}" alt="Logo">
                  @elseif($ref->dropzone->id == 3)
                    <img class="center-block img-responsive img-invite" src="{{ asset('img/logos/puerto/logo_square_puerto.png') }}" alt="Logo">
                  @endif

                  <h3 class="text-uppercase text-black-ct"><strong>¡Y te invita a vivir esta gran experiencia!</strong></h3>
                  <h4 class="text-uppercase text-black-ct"><strong>PODRÁS CONSEGUIR TU SALTO EN PARACAIDAS HASTA POR
                      ${{$ref->getJump()->online_deposit}}.00 MXN</strong></h4>
                  <p class="text-muted">Sólo tienes que seguir los siguientes pasos:</p>
                </div>
                <div class="column one-third column_list">
                  <div class="list_item lists_4 clearfix">
                    <div class="circle-custom">
                      1
                    </div>
                    <div class="list_right_custom">
                      Reserva en este momento con un depósito de $1,000.00 MXN
                    </div>
                  </div>
                </div>
                <div class="column one-third column_list">
                  <div class="list_item lists_4 clearfix">
                    <div class="circle-custom">
                      2
                    </div>
                    <div class="list_right_custom">
                      Elige la <strong>fecha de tu salto<sup><a href="#condiciones">1</a></sup></strong>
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
                        Invita a tus amigos para que aprovechen esta misma
                        <strong>promoción por un tiempo limitado<sup><a href="#condiciones">2</a></sup></strong> y por cada uno que haga su
                        reservación y depósito recibirás una bonificación de $400.00 MXN <strong>a tu salto<sup><a href="#condiciones">3</a></sup></strong>.
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="section center full-width">
            <div class="section_wrapper clearfix">
              <div class="items_group clearfix">
                <div class="column one">
                  <div class="section_no_hover">
                    <h4>
                      Si logras que 7 de tus amigos reserven y depositen, tu salto costará $1,000.00
                      <br>
                      <strong>¡Solamente tu deposito!</strong>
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
                  <h3 class="text-uppercase text-blue-ct"><strong>¡Reserva en Línea!</strong></h3>
                  <p>Fecha límite para aceptar esta invitación {{ $ref->jump_date->subWeek(1)->format('d-m-Y') }}
                    o agotar la disponibilidad.</p>
                  <p>Invitación válida para
                    {{ floor($ref->getReservationDiff()/400) }}
                    personas.</p>
                  <p>Acepta la invitación de {{ $ref->org_name }} y atrévete a tener una de las mejores experiencias de tu vida.</p>
                  <p>Aprovecha esta promoción ¡YA!</p>
                </div>
                <div class="column one column_column">
                  <div class="column_attr ">
                    <a class="btn btn-reserve btn-default btn-lg" href="{{ route('online.step.one',[$ref->dropzone_id, $ref->code]) }}" target="_blank"><span class="button_label">¡Reserva Ahora!</span></a>
                  </div>
                </div>
                <div class="column one column_column">
                  <div class="column_attr ">
                    <p>Más información sobre el salto Tándem: <a target="_blank" href="{{ route('referral.tandem') }}">Click Aquí</a></p>
                  </div>
                </div>
                <div id="condiciones" class="column one column_column">
                  <div class="column_attr text-notes text-left">
                    <p><span>1.</span> Tu salto puede ser programado hasta {{ \Carbon\Carbon::now()->addMonths(6)->format('d-m-Y') }} como fecha límite.</p>
                    <p><span>2.</span> Promoción válida hasta el {{ \Carbon\Carbon::parse($ref->promotion->is_active_to)->format('d-m-Y') }}.</p>
                    <p><span>3.</span> El precio del salto es ${{ $ref->getJump()->regular_price }} MXN, la diferencia
                      deberá ser pagada el día del salto; por cada amigo que reserve y deposite antes de la fecha límite,
                      te abonaremos ${{ $ref->promotion->promo_amount }}.00 MXN a lo restante por pagar, es decir, si 7 amigos reservan y depositan,
                      ya no tendrás que pagar nada el día de tu salto. </p>
                  </div>
                  <div class="column_attr ">
                    <p class="text-danger">Promoción válida al {{ \Carbon\Carbon::parse($ref->promotion->is_active_to)->format('d-m-Y') }} y/o hasta agotar disponibilidad.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div style="min-height: 60px"></div>

@endsection
