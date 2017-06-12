@if(\Carbon\Carbon::now()<=$b->jump_date->subDays(4))
    @if($b->getReservationDiff()!=0 OR $b->getReferrals()->count()!=0)
        <h4 style="text-decoration: underline">Promociones Activas</h4>
        <div class="col-xs-12">
            <h5 class="no-margin text-center">Tienes accesso a la promoción: Invita Amigos</h5>
        </div>
        @if($b->getReservationDiff()/400>0)
            <div class="col-xs-12">
                <p class="text-center">
                    Puedes invitar a tus amigos usando cualquiera de los siguientes métodos:
                </p>
                <!--
                            <form role="form" action="" method="">
                                <div class="col-xs-8">
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Introduzca el email aquí">
                                </div>
                                <div class="col-xs-4">
                                    <button type="submit" class="btn btn-sm btn-flat btn-block btn-info">Enviar Invitación</button>
                                </div>
                            </form>
                    -->
            </div>
            <div class="col-xs-12 col-sm-6">
                @if($b->dropzone_id=1)
                    <a
                            class="btn btn-sm btn-flat btn-block btn-primary"
                            href="mailto:?subject=Invitación para Saltar en Paracaídas&body=¡Que emoción!%0D%0A Estás a un paso de la puerta del avión de ¡{{$b->dropzone->name}}! Completa tu reservación en el siguiente enlace: %0D%0A %0D%0A {{ route('referral.invite',[$b->code]) }} %0D%0A %0D%0A Da click aquí para saber como llegar:%0D%0A %0D%0A https://goo.gl/maps/zuPeBDDQQBS2 %0D%0A %0D%0A Te recordamos que los pagos en línea son completamente seguros.%0D%0A¡Nos vemos en el cielo!">
                        <i class="fa fa-2x fa-envelope"></i>&nbsp;Invita vía E-mail
                    </a>
                @elseif($b->dropzone_id=2)
                    <a
                            class="btn btn-sm btn-flat btn-block btn-primary"
                            href="mailto:?subject=Invitación para Saltar en Paracaídas&body=¡Que emoción!%0D%0A Estás a un paso de la puerta del avión de ¡{{$b->dropzone->name}}! Completa tu reservación en el siguiente enlace: %0D%0A %0D%0A {{ route('referral.invite',[$b->code]) }} %0D%0A %0D%0A Da click aquí para saber como llegar:%0D%0A %0D%0A https://goo.gl/maps/5HrVbJ5U3KQ2 %0D%0A %0D%0A Te recordamos que los pagos en línea son completamente seguros.%0D%0A¡Nos vemos en el cielo!">
                        <i class="fa fa-2x fa-envelope"></i>&nbsp;Invita vía E-mail
                    </a>
                @elseif($b->dropzone_id=3)
                    <a
                            class="btn btn-sm btn-flat btn-block btn-primary"
                            href="mailto:?subject=Invitación para Saltar en Paracaídas&body=¡Que emoción!%0D%0A Estás a un paso de la puerta del avión de ¡{{$b->dropzone->name}}! Completa tu reservación en el siguiente enlace: %0D%0A %0D%0A {{ route('referral.invite',[$b->code]) }} %0D%0A %0D%0A Da click aquí para saber como llegar:%0D%0A %0D%0A https://goo.gl/maps/ymVaE5RPhQr %0D%0A %0D%0A Te recordamos que los pagos en línea son completamente seguros.%0D%0A¡Nos vemos en el cielo!">
                        <i class="fa fa-2x fa-envelope"></i>&nbsp;Invita vía E-mail
                    </a>
                @endif
            </div>
            <div class="col-xs-12 col-sm-6">
                <a
                        class="btn btn-sm btn-flat btn-block btn-success"
                        href="whatsapp://send?text={{ route('referral.invite',[$b->code]) }}" data-action="share/whatsapp/share">
                    <i class="fa fa-2x fa-whatsapp"></i>&nbsp;Invita vía Whatsapp
                </a>
            </div>
        @else
            <p class="alert alert-success">
                ¡Felicidades! ya has obtenido el Máximo de Invitados.
            </p>
        @endif
        <div class="col-xs-12 margin-top-20">
            <p class="alert alert-info text-center">
                Por cada amigo que invites, reserve y haga su depósito se abonará $ {{ $b->promotion->promo_amount }} MXN a tu
                diferencia por pagar en la zona de salto. Recuerda: que los Invitados de tus amigos no bonifican a tu cuenta.
                <br>
            </p>
            <h5>
                Te faltan {{ floor($b->getReservationDiff()/$b->promotion->promo_amount) }} amigos para lograr el objetivo.
                <small style="color: darkred;">(Fecha limite para que ellos hagan su depósito {{ $b->jump_date->subDays(5)->format('d-m-Y') }})
                </small>
            </h5>
            <p class=""  style="color: darkred;">
                La promoción "Invita Amigos" finaliza el:
                @if(\Carbon\Carbon::now()<=$b->jump_date)
                    {{ \Carbon\Carbon::parse($b->promotion->is_active_to)->format('d-m-Y') }}
                @endif

            </p>
        </div>
    @else
        <p class="alert alert-success">
            ¡Felicidades! ya has realizado el pago completo de tu reservación.
        </p>
    @endif
@endif


