
<!DOCTYPE html>
<html>
<head>
    <title>Openpay - Dashboard</title>
    <link href="/favicon.ico?v=5" rel="icon" type="image/x-icon" />
    <link href="/favicon.ico?v=5" rel="shortcut icon" type="image/x-icon" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
    <meta charset="UTF-8">
    <style>
        @media print {
            @page {
                size: 210mm 260mm;
                margin: 10mm;
            }
            body {
            }

            .page-break {
                page-break-after: always;
            }

            html, body {
                width: 1000px;
            }

            table {
                width: 500px;
                margin: 0 auto;
            }
        }
    </style>

</head>
<body>
    <input type="text" value="{{ $date }}" id="date" name="date" style="display: none;">

    <table width="500px" align="center" style="margin:0 auto;" cellpadding="0" cellspacing="0" >


            <tr>
                <td>
                </td>
            </tr>
        </table>

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"
            integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
            crossorigin="anonymous"></script>
    <script>
        $(function () {

            $.ajax({
                url: '{!! route('openpay.receipts.get',[$dz,$date]) !!}',
                success: function (result) {

                    if(result.length<=0) {
                        $(document.body).append("<h1>No Data to Show</h1>");
                        return;
                    }

                    result.forEach(function (item, index) {
                        var card = JSON.parse(item.additional_data);
                        generateReceipts(item, card, index);
                    });

                    window.print();
                },
                error: function (result) {

                }
            });
        });

        function generateReceipts(paymentData, cardData, index){
            generateHTML(paymentData, cardData, index);
        }

        function generateReceipts (paymentData, cardData, index) {
            var receiptAmount = (paymentData.receipt_amount !== null) ? paymentData.receipt_amount : paymentData.amount;
            var body = $(document.body);

            body.append("<table id=\"receipt" + index + "\" width=\"500px\" align=\"center\" style=\"margin:0 auto;\" cellpadding=\"0\" cellspacing=\"0\" ></table>");
            var receipt = $('#receipt' + index );
            receipt.append("<tr><td></td></tr>");
            receipt.append("<tr></tr>");
            receipt.append("<tr>\n" +
                "                <td id=\"contents" + index + "\" style=\"border:1px solid #CCC;\">\n" +
                "                    <!-- LOGO EMPRESA -->\n" +
                "\n" +
                "\n" +
                "\n" +
                "                    <!-- FIRMA  -->\n" +
                "\n" +
                "                    <!-- FOOTER  -->\n" +
                "\n" +
                "\n" +
                "\n" +
                "                </td>\n" +
                "            </tr>");

            var contents = $("#contents"+index);
            contents.append("<table width=\"500px\" style=\"font-family:Helvetica, Arial, sans-serif; font-size:18px; line-height:25px; text-align:center;\">\n" +
                "                        <tr>\n" +
                "                            <td width=\"55\"></td>\n" +
                "                            <td width=\"390\"></td>\n" +
                "                            <td width=\"55\"></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"padding-top:30px;\"><h2>GRUPO CENTRO DEPORTIVO DE PARACAIDISMO CUAUTLA A.C.</h2></td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td>Venta</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"padding-top:20px;\">Número de tarjeta</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"font-size:24px; font-weight:bold; line-height:30px;\">\n" +
                "                            " + cardData.card_number + "</td><td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"padding-bottom:15px;\">" + cardData.bank_name + " - " + cardData.brand +"</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"border-top:1px solid #4f4f4f;\"></td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"padding-top:15px;\">Monto de pago (MXN)</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"font-size:50px; font-weight:normal; line-height:60px; \"> $ " + receiptAmount + ".00 </td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td>Concepto del pago</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"padding-bottom:15px;\">" + paymentData.bdesc + "</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"border-top:1px solid #4f4f4f;\"></td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td>Id de transacción " + paymentData.openpay_trans_id + "</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"padding-top:15px;\">Número de autorización " + paymentData.type.split('|')[1].trim() + "</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "\n" +
                "\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"padding-top:15px;\">" + isMSI(paymentData) + "</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "\n" +
                "\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td>Fecha y hora del cargo</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td>" + paymentData.created_at + "</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                    </table>");

            // Firma
            contents.append("<table>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td height=\"50\"></td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td height=\"30\" style=\"font-family:Helvetica, Arial, sans-serif; font-size:17px; line-height:22px;\">Firma:</td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td width=\"125\"></td>\n" +
                "                            <td width=\"400\" height=\"50\" style=\"border-top:1px #4f4f4f solid; text-align:center; font-family:Helvetica, Arial, sans-serif; font-size:17px; line-height:22px;\"> " + cardData.holder_name + "</td>\n" +
                "                            <td width=\"125\"></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td></td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                    </table>");

            // Footer
            contents.append("<table width=\"500px\">\n" +
                "                        <tr>\n" +
                "                            <td width=\"55\"></td>\n" +
                "                            <td width=\"390\" style=\"border-top:1px #4f4f4f solid; font-family:Helvetica, Arial, sans-serif; font-size:11px; line-height:13px; padding-top:20px;\">\n" +
                "                                El presente pagaré es negociable únicamente con instituciones bancarias, a excepción que este sea suscrito por tarjetahabientes de American Express.<br><br>\n" +
                "                                Por este pagaré me obligo incondicionalmente a pagar a la orden del banco acreditante el importe de este título, este pagare procede del contrato de apertura de crédito que el banco acreditante y el tarjetahabiente tienen.<br><br>\n" +
                "                                Reconozco y acepto que el presente es comprobante de la operación señalada. El cual tiene el mero valor probatorio y fuerza legal en virtud de que firme y/o digite mi firma electrónica, la cual es de mi exclusiva responsabilidad por lo que manifiesto plena conformidad respecto al cargo efectuado a la cuenta de la que deriva esta tarjeta. <br><br>\n" +
                "                                Nota: Incluir copia digital de identificación oficial con firma así como la tarjeta objeto del cargo por ambas caras.\n" +
                "                            </td>\n" +
                "                            <td width=\"55\"></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td style=\"font-family:Helvetica, Arial, sans-serif; font-size:11px; line-height:13px; padding-top:20px; text-align:center;\">\n" +
                "                                <div>Powered by OpenPay</div>\n" +
                "                                <div>We power eCommerce & mCommerce</div>\n" +
                "                            </td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                        <tr>\n" +
                "                            <td></td>\n" +
                "                            <td height=\"30\"></td>\n" +
                "                            <td></td>\n" +
                "                        </tr>\n" +
                "                    </table>");

            body.append("<div class=\"page-break\">");
        }

        function isMSI(paymentData) {
            if(paymentData.payment_plan !== null) return "A " + JSON.parse(paymentData.payment_plan).payments + " MSI";
            return "";
        }
    </script>
</body>
</html>
