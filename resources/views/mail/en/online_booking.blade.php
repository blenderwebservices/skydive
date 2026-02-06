@extends('mail.en.noti_layout')

@section('message_type','Reservation')
@section('subtitle', 'Reservation Confirmation')

@section('subject', 'We have processed your Reservation.')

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
                                                            <h3 style="color: darkred"> To finish your Reservation one of operators will be contacting you.</h3>
                                                            <h3 style="color: darkred"> If we fail to contact you past 24 hours after your Reservation Request, please contact us on the phone shown below.</h3>
                                                            <h3> One of us will contact you Shortly.</h3>
                                                            <ul>
                                                                <li>
                                                                    This is an automatically generated message, please do not try to respond to this mail.
                                                                </li>
                                                                <li>
                                                                    Please verify all your information, in case of any mistake contact us directly on the following phone:
                                                                </li>
                                                                <li>
                                                                    <phone> +52 55 5517.8529</phone>
                                                                </li>
                                                            </ul>
                                                            <h3 mc:edit="header" style="color:#5F5F5F;line-height:125%;font-family:Helvetica,Arial,sans-serif;font-size:20px;font-weight:normal;margin-top:0;margin-bottom:3px;text-align:left;">Reservation Data</h3>
                                                            <div mc:edit="body" style="text-align:left;font-family:Helvetica,Arial,sans-serif;font-size:15px;margin-bottom:0;color:#5F5F5F;line-height:135%;">
                                                                <table style="width: 100%">
                                                                    <tbody >
                                                                    <tr>
                                                                        <th>Creation Date</th>
                                                                        <td><?php echo date('l d-m-y h:i:s A'); ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Creation Date</th>
                                                                        <td><?php echo date('l d-m-y h:i:s A'); ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Full Name</th>
                                                                        <td>{{ $name }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Email</th>
                                                                        <td>{{ $email }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Jump Date</th>
                                                                        <td>{{ $date}}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Phone Number</th>
                                                                        <td>{{ $phone }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Quantity of Jumpers</th>
                                                                        <td>{{ $people }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Photo and Video Package</th>
                                                                        <td>{{ $videoOption }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Type of Reservation</th>
                                                                        <td>{{ $type }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Comments</th>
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