@extends('mail.notificaciones')

@section('subtitle', 'BOOGIE 2017')

@section('subject', 'Mensaje automatico de Registro de Diver')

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
                                                        <h3 mc:edit="header" style="color:#5F5F5F;line-height:125%;font-family:Helvetica,Arial,sans-serif;font-size:20px;font-weight:normal;margin-top:0;margin-bottom:3px;text-align:left;">Datos / Data</h3>
                                                        <p class="text-muted"> Este es un Mensaje Generado Automaticamente, no intente responder al mismo, por favor verifique su informacion.</p>
                                                        <p class="text-muted"> This is an automatic generated message, please do not reply. Verify your information</p>
                                                        <h6>Phone: <phone> +52 (1) 55 5517.8529</phone></h6>
                                                        <div mc:edit="body" style="text-align:left;font-family:Helvetica,Arial,sans-serif;font-size:15px;margin-bottom:0;color:#5F5F5F;line-height:135%;">
                                                            <table>
                                                                <tbody >
                                                                <tr>
                                                                    <td>Date:</td>
                                                                    <td><?php echo date('l d-m-y h:i:s A'); ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Name</td>
                                                                    <td>{{ $Name }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>LastName</td>
                                                                    <td>{{ $LastName }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Email</td>
                                                                    <td>{{ $Email }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Phone</td>
                                                                    <td>{{ $Phone }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Jumps</td>
                                                                    <td>{{ $Jumps }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>License</td>
                                                                    <td>{{ $License }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>LicenseNumber</td>
                                                                    <td>{{ $LicenseNumber }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Dropzone</td>
                                                                    <td>{{ $Dropzone }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Preference</td>
                                                                    <td>{{ $Preference }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Country</td>
                                                                    <td>{{ $Country }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Tshirt</td>
                                                                    <td>{{ $Tshirt }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>DateArrival</td>
                                                                    <td>{{ $DateArrival }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>DateDeparture</td>
                                                                    <td>{{ $DateDeparture }}</td>
                                                                </tr>

                                                                <tr>
                                                                    <td>ContactFullName</td>
                                                                    <td>{{ $ContactFullName }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>ContactPhone</td>
                                                                    <td>{{ $ContactPhone }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>ContactEmail</td>
                                                                    <td>{{ $ContactEmail }}</td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <h4> Si aun no ha realizado su pago, por favor dirijase a <a href="http://www.skydivecuautla.com/boogiepayment">"ESTA"</a> pagina.</h4>
                                                        <h4> If you haven't done your payment yet, please refer to <a href="http://www.skydivecuautla.com/boogiepayment">"THIS"</a> page.</h4>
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
