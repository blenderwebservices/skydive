@extends('mail.es.noti_layout')

@section('message_type','Reservacion en '.$booking->dropzone->description)
@section('subtitle', 'Reservación en Línea')

@section('subject', 'Su Reservación ha sido registrada satisfactoriamente.')

@section('content')

    <!-- MODULE ROW // 2 COLUMNS TEXT// -->
    <!--  The "mc:hideable" is a feature for MailChimp which allows
        you to disable certain row. It works perfectly for our row structure.
        http://kb.mailchimp.com/article/template-language-creating-editable-content-areas/
    -->
    <tr mc:hideable>
        <td align="center" valign="top">
            <!-- CENTERING TABLE // -->
            <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="#F8F8F8">
                <tr>
                    <td align="center" valign="top">
                        <!-- FLEXIBLE CONTAINER // -->
                        <table border="0" cellpadding="0" cellspacing="0" width="500" class="flexibleContainer">
                            <tr>
                                <td align="center" valign="top" width="500" class="flexibleContainerCell">
                                    <table border="0" cellpadding="30" cellspacing="0" width="100%">
                                        <tr>
                                            <td align="center" valign="top">

                                                <!-- CONTENT TABLE // -->
                                                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                                    <tr>
                                                        <td valign="top" class="textContent">
                                                            <!--
                                                                The "mc:edit" is a feature for MailChimp which allows
                                                                you to edit certain row. It makes it easy for you to quickly edit row sections.
                                                                http://kb.mailchimp.com/templates/code/create-editable-content-areas-with-mailchimps-template-language
                                                            -->
                                                            <h3 style="color: darkred"> Para finalizar su reservación elija un mentodo de pago en nuestro sitio web:
                                                                <a href="{{ route('paypal.confirm',['bookings'=>$booking->code]) }}">aquí</a>
                                                                .</h3>
                                                            <h3 style="color: darkred"> Si no finaliza el pago 24 horas despues de haber realizado la reservacion, ésta será eliminada automaticamente.</h3>
                                                            <ul>
                                                                <li>
                                                                    Este es un mensaje generado automaticamente, no intente responder al mismo.
                                                                </li>
                                                                <li>
                                                                    Revise de nuevo su información y en caso de haber problemas póngase en contacto a los siguientes numeros.
                                                                </li>
                                                                <li>
                                                                    <phone> +52 55 5517.8529</phone>
                                                                </li>
                                                            </ul>
                                                            <h3 mc:edit="header" style="color:#5F5F5F;line-height:125%;font-family:Helvetica,Arial,sans-serif;font-size:20px;font-weight:normal;margin-top:0;margin-bottom:3px;text-align:left;">Datos de Reserva</h3>
                                                            <div mc:edit="body" style="text-align:left;font-family:Helvetica,Arial,sans-serif;font-size:15px;margin-bottom:0;color:#5F5F5F;line-height:135%;">
                                                                <table style="width: 100%">
                                                                    <tbody >
                                                                    <tr>
                                                                        <th colspan="2" style="text-align: center; font-weight: bold;">Detalles de la Reserva</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Dropzone</th>
                                                                        @if($booking->dropzone->id==1)
                                                                            <td style="color: #0099da; font-weight: bolder; font-size: 1.5em">
                                                                        @elseif ($booking->dropzone->id==1)
                                                                            <td style="color: #e73c3c; font-weight: bolder; font-size: 1.5em">
                                                                        @else
                                                                            <td style="color: #fbad17; font-weight: bolder; font-size: 1.5em">
                                                                        @endif
                                                                                {{$booking->dropzone->name}}
                                                                            </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Código</th>
                                                                        <th >{{ $booking->code }}</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Fecha de Reserva</th>
                                                                        <td><?php echo date('l d-m-y h:i:s A'); ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Nombre</th>
                                                                        <td>{{ $booking->getLeader()->first_name.' '.$booking->getLeader()->last_name }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Email</th>
                                                                        <td>{{ $booking->getLeader()->email }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Fecha y Hora de Salto</th>
                                                                        <td>{{ $booking->jump_date->format('d-M-Y').' / '.$booking->jump_time }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Teléfono</th>
                                                                        <td>{{ $booking->getLeader()->phone }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Cant. de Personas</th>
                                                                        <td>{{ $booking->customers->count() }} pax</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Comentarios</th>
                                                                        <td>{{ $booking->comments }}</td>
                                                                    </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <!-- // CONTENT TABLE -->

                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <!-- // FLEXIBLE CONTAINER -->
                    </td>
                </tr>
            </table>
            <!-- // CENTERING TABLE -->
        </td>
    </tr>
    <!-- // MODULE ROW -->


    <!-- MODULE ROW // -->
    <tr>
        <td align="center" valign="top">
            <!-- CENTERING TABLE // -->
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td align="center" valign="top">
                        <!-- FLEXIBLE CONTAINER // -->
                        <table border="0" cellpadding="0" cellspacing="0" width="500" class="flexibleContainer">
                            <tr>
                                <td align="center" valign="top" width="500" class="flexibleContainerCell">
                                    <table border="0" cellpadding="30" cellspacing="0" width="100%">
                                        <tr>
                                            <td align="center" valign="top">

                                                <!-- CONTENT TABLE // -->
                                                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                                    <tr>
                                                        <td valign="top" class="textContent">
                                                            <div style="text-align:center;font-family:Helvetica,Arial,sans-serif;font-size:15px;margin-bottom:0;margin-top:3px;color:#5F5F5F;line-height:135%;">
                                                                Si tiene algun problema para visualizar este mensaje, contacte al<br>
                                                                <address>
                                                                    <a href="mailto:webmaster@skydivecuautla.com">Webmaster </a>
                                                                </address>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <!-- // CONTENT TABLE -->

                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <!-- // FLEXIBLE CONTAINER -->
                    </td>
                </tr>
            </table>
            <!-- // CENTERING TABLE -->
        </td>
    </tr>
    <!-- // MODULE ROW -->
@endsection