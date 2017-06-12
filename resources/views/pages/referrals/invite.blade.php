@extends('layouts.bookings')

@section('title', 'Referidos - Invitación')

@section('customscripts')
  <link href="{{ asset('css/referrals/invite/structure.css') }}" rel="stylesheet" title="default">
  <link href="{{ asset('css/referrals/invite/custom.css') }}" rel="stylesheet" title="default">
@stop

@section('content')
  <header class="main-header no-margin-bottom" style="background-color: darkgray;">
    <div class="container">
      <h1 class="page-title">Invitación de Referidos</h1>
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
                  <p>Tu amigo @{{persona}} saltará en paracaídas en:</p>
                  <img class="center-block img-responsive img-invite" src="{{ asset('img/logos/cuautla/logo_square_cuautla.png') }}" alt="Logo">
                  <h3 class="text-uppercase text-black-ct"><strong>¡Y te invita a vivir esta gran experiencia!</strong></h3>
                  <p class="text-muted">Sólo tienes que seguir los siguientes pasos:</p>
                </div>
<<<<<<< HEAD

                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ route('online.step.one',[$ref->dropzone_id,$ref->code]) }}" target="_blank" class="btn btn-flat btn-block btn-success">
                            ¡Reserva Ahora!
                        </a>
=======
                <div class="column one-third column_list">
                  <div class="list_item lists_4 clearfix">
                    <div class="circle-custom">
                      1
                    </div>
                    <div class="list_right_custom">
                        Reserva en este momento con un despósito de $1,000.00 MXN
                    </div>
                  </div>
                </div>
                <div class="column one-third column_list">
                  <div class="list_item lists_4 clearfix">
                    <div class="circle-custom">
                      2
                    </div>
                    <div class="list_right_custom">
                        Elige la <strong>fecha de tu salto</strong><small class="small-hiper">1</small>
>>>>>>> 4b277a2bb5ef476c708739797ed0f97456c6b76a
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
                        Invita a tus amigos para que aprovechen esta misma <strong>promoción por un tiempo limitado </strong><small class="small-hiper">2</small> y por cada uno que aga su reservación y despósito resivirás una bonificación de $400.00 MXN <strong>a tu salto.</strong> <small class="small-hiper">3</small>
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
                    <p>
                      Si logras que 7 de tus amigos reserven y depositen, tu saldo costará $1,000.00
                      <br>
                      <strong>¡Solamente tu deposito!</strong>
                    </p>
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
                  <p>Fecha límite para aceptar esta invitiación @{{Y -m -d}} y/o hasta agotar la disponibilidad.</p>
                  <p>Invitación válidad para 7 personas.</p>
                  <p>Acepta la invitación de @{{nombre}} y atrévete a tener una de las mejores experiencias de tu vida.</p>
                  <p>Aprovecha esta promoción ¡YA!</p>
                </div>
                <div class="column one column_column">
                  <div class="column_attr ">
                    <a class="btn btn-default btn-lg" href="#" target="_blank"><span class="button_label">¡Reserva Ahora!</span></a>
                  </div>
                </div>
                <div class="column one column_column">
                  <div class="column_attr ">
                    <p>Más información sobre el salto Tándem: <a href="">Click Aquí</a></p>
                  </div>
                </div>
                <div class="column one column_column">
                  <div class="column_attr text-notes">
                    <p>1. Tu salto puede ser programado hasta @{{Y-m-d}} como fecha límite.</p>
                    <p>2. Promoción válida hasta el 30/04/2017</p>
                    <p>3. El precio del salto es $3,800.00 MXN, la diferencia deberá ser pagada el día del salto; por cada amigo que reserve y deposite antes de la fecha límite, te abonaremos $400.00 MXN a lo restante por pagar, es decir, si 7 amigos reservan y depositan, ya no tendrás que pagar nada el día de tu salto. </p>
                  </div>
                  <div class="column_attr ">
                    <p class="text-danger">Promoción válida al 30/04/2017 y/o hasta agotar disponibilidad.</p>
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
