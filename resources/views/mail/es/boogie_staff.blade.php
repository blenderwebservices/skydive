@extends('mail.es.noti_layout')

@section('message_type','Registro de Boogie Skydive Cuautla')

@section('subtitle', 'Registro de Boogie')

@section('subject', 'Mensaje generado automaticamente por el Sitio Web')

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
                                                        <h3 mc:edit="header" style="color:#5F5F5F;line-height:125%;font-family:Helvetica,Arial,sans-serif;font-size:20px;font-weight:normal;margin-top:0;margin-bottom:3px;text-align:left;">Datos de Formulario</h3>
                                                        <div mc:edit="body" style="text-align:left;font-family:Helvetica,Arial,sans-serif;font-size:15px;margin-bottom:0;color:#5F5F5F;line-height:135%;">
                                                            <table>
                                                                <tbody >
                                                                    <tr>
                                                                        <td>Fecha:</td>
                                                                        <td><?php echo date('l d-m-y h:i:s A'); ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Nombre</td>
                                                                        <td>{{ $Name }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Apellido</td>
                                                                        <td>{{ $LastName }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Email</td>
                                                                        <td>{{ $Email }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Telefono</td>
                                                                        <td>{{ $Phone }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Cantidad de Saltos</td>
                                                                        <td>{{ $Jumps }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Tipo de Licencia</td>
                                                                        <td>{{ $License }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Numero de Licencia</td>
                                                                        <td>{{ $LicenseNumber }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Zona de Salto</td>
                                                                        <td>{{ $Dropzone }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Preferencias</td>
                                                                        <td>{{ $Preference }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pais</td>
                                                                        <td>{{ $Country }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Talla de Playera</td>
                                                                        <td>{{ $Tshirt }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Fecha de llegada</td>
                                                                        <td>{{ $DateArrival }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Fecha de Regreso</td>
                                                                        <td>{{ $DateDeparture }}</td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td>Contacto - Nombre Completo</td>
                                                                        <td>{{ $ContactFullName }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Contacto - Numero de Telefono</td>
                                                                        <td>{{ $ContactPhone }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Contacto - Email</td>
                                                                        <td>{{ $ContactEmail }}</td>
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