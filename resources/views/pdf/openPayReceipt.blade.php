<!DOCTYPE html>
<html>
<head>
    <title>Openpay - Dashboard</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
    <meta charset="UTF-8">
    <style>
        @media print {
            @page {
                size: 210mm 260mm;
                margin: 10mm;
            }
            body {
                page-break-after: avoid;
            }
            html, body {
                width: 1000px;
            }
        }
    </style>
    <script>
        $(document).ready(function() {
            window.print();
        });
    </script>
</head>
<body>
    <table width="500px" align="center" style="margin:0 auto;" cellpadding="0" cellspacing="0">
        <tr>
            <td>
            </td>
        </tr>
        @foreach($payments as $p)
            <tr>
                <td style="border:1px solid #CCC;">
                    <!-- LOGO EMPRESA -->
                    <table width="500px" style="font-family:Helvetica, Arial, sans-serif; font-size:18px; line-height:25px; text-align:center;">
                        <tr>
                            <td width="55"></td>
                            <td width="390"></td>
                            <td width="55"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="padding-top:30px;"><h2>GRUPO CENTRO DEPORTIVO DE PARACAIDISMO CUAUTLA A.C.</h2></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Venta</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="padding-top:20px;">Número de tarjeta</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="font-size:24px; font-weight:bold; line-height:30px;"> {{ json_decode($p->additional_data)->card_number }} </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="padding-bottom:15px;"> TIPOOOOOO DE TARJETAAAAAAA </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="border-top:1px solid #4f4f4f;"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="padding-top:15px;">Monto de pago (MXN)</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="font-size:50px; font-weight:normal; line-height:60px; ">$ MONTOOOOOOOOO DE PAGOOOOOO</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Concepto del pago</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="padding-bottom:15px;">CANTIDAD DE GENTEEEE x 17,000 ft Premium (Reserva #COOOOODIGO DE RESERVAAA)</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="border-top:1px solid #4f4f4f;"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Id de transacción XXXZXZXZXZXZXZXZXZXZX</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="padding-top:15px;">Número de autorización NUUUUUUUMERO</td>
                            <td></td>
                        </tr>


                        <tr>
                            <td></td>
                            <td style="padding-top:15px;">A MSI ? ?? ? ? ? ? ? ? ? ? ? ? ? ? ?</td>
                            <td></td>
                        </tr>


                        <tr>
                            <td></td>
                            <td>Fecha y hora del cargo</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>miércoles 18 de octubre del 2017, 16:59:18 hrs.  //// FEEEECHAAA Y HOOOORA</td>
                            <td></td>
                        </tr>
                    </table>


                    <!-- FIRMA  -->

                    <table>
                        <tr>
                            <td></td>
                            <td height="50"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td height="30" style="font-family:Helvetica, Arial, sans-serif; font-size:17px; line-height:22px;">Firma:</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td width="125"></td>
                            <td width="400" height="50" style="border-top:1px #4f4f4f solid; text-align:center; font-family:Helvetica, Arial, sans-serif; font-size:17px; line-height:22px;"> JOSE ARAQUE</td>
                            <td width="125"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>

                    <!-- FOOTER  -->

                    <table width="500px">
                        <tr>
                            <td width="55"></td>
                            <td width="390" style="border-top:1px #4f4f4f solid; font-family:Helvetica, Arial, sans-serif; font-size:11px; line-height:13px; padding-top:20px;">
                                El presente pagaré es negociable únicamente con instituciones bancarias, a excepción que este sea suscrito por tarjetahabientes de American Express.<br><br>
                                Por este pagaré me obligo incondicionalmente a pagar a la orden del banco acreditante el importe de este título, este pagare procede del contrato de apertura de crédito que el banco acreditante y el tarjetahabiente tienen.<br><br>
                                Reconozco y acepto que el presente es comprobante de la operación señalada. El cual tiene el mero valor probatorio y fuerza legal en virtud de que firme y/o digite mi firma electrónica, la cual es de mi exclusiva responsabilidad por lo que manifiesto plena conformidad respecto al cargo efectuado a la cuenta de la que deriva esta tarjeta. <br><br>
                                Nota: Incluir copia digital de identificación oficial con firma así como la tarjeta objeto del cargo por ambas caras.
                            </td>
                            <td width="55"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="font-family:Helvetica, Arial, sans-serif; font-size:11px; line-height:13px; padding-top:20px; text-align:center;">
                                <div>Powered by</div>
                                <img src="http://images.openpay.mx/logo.gif" alt="Openpay Logo" width="124px" height="28px">
                                <div>We power eCommerce & mCommerce</div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td height="30"></td>
                            <td></td>
                        </tr>
                    </table>

                </td>
            </tr>
        @endforeach
        <tr>
            <td>
            </td>
        </tr>
    </table>
    <style>
        table.border-black, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: justify;
        }

        table, th, td {
            text-align: justify;
        }

        td{
            white-space:nowrap;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</body>
</html>
