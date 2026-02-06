@extends('mail.es.noti_layout')

@section('message_type','Notificacion de Contacto')
@section('subtitle', 'Notificacion de Contacto')

@section('subject', 'Hemos Recibido Su Mensaje')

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
                                                        <h3> En Breve nos Pondremos en contacto con usted.</h3>
                                                        <ul>
                                                            <li>
                                                                Este es un Mensaje Generado Automaticamente, no intente responder al mismo.
                                                            </li>
                                                            <li>
                                                                Revise de Nuevo su informacion y en caso de haber problemas pongase en contacto con los siguientes numeros.
                                                            </li>
                                                            <li>
                                                                <phone> +52 (1) 55 5517.8529</phone>
                                                            </li>
                                                        </ul>


                                                        <h3 mc:edit="header" style="color:#5F5F5F;line-height:125%;font-family:Helvetica,Arial,sans-serif;font-size:20px;font-weight:normal;margin-top:0;margin-bottom:3px;text-align:left;">Datos de Contacto</h3>
                                                        <div mc:edit="body" style="text-align:left;font-family:Helvetica,Arial,sans-serif;font-size:15px;margin-bottom:0;color:#5F5F5F;line-height:135%;">
                                                            <table style="width: 100%;">
                                                                <tbody >
                                                                <tr>
                                                                    <th>Fecha</th>
                                                                    <td><?php echo date('l d-m-y h:i:s A'); ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Nombre</th>
                                                                    <td>{{ $name }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Email</th>
                                                                    <td>{{ $email }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Telefono</th>
                                                                    <td>{{ $phone }}</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Comentarios</th>
                                                                    <td>{{ $comments }}</td>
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

@endsection