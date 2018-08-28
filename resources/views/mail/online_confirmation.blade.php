<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>confirmación</title>
    <style>
        body{ font-family: arial,sans-serif;}
        #body{margin:0 auto;width: 600px;background-color: #fff;}
        table, table tbody, table thead{margin:0 auto;border-spacing: 0;border-collapse: collapse; max-width: 600px;}
        h1, h2, h3, h4, h5, h6, p, span, small{font-family:}
        .t-logo{margin: 0 auto;}
        .t-blue-cuautla{color: #3a4fa2;}
        .t-red{color: #D0011B;}
        .t-white{color: #FFF}
        .t-lightblue{color:#59a3e8;}
        .t-left{text-align: left;}
        .t-right{text-align: right;}
        .t-center{text-align: center}
        .t-justify{text-align: justify }
        .t-uppercase{text-transform: uppercase}
        .t-lowercase{text-transform: lowercase}
        .t-italic{text-transform: italic}
        .t-capitalize{text-transform: capitalize;}
        .bg-yellow{background-color: #F8E71C; width: 600px;}
        .bg-gray{background-color: #e2e0e0; width: 500px;}
        .bg-red{background-color: #D0011B; width: 600px;}
        .margin-top-40{margin-top: 40px;}
        .margin-top-30{margin-top: 30px;}
        .margin-top-10{margin-top: 10px;}
        .padding-lr20{padding: 0 20px 0 20px;}
        .with-border th, .with-border td{border: 1px solid #ddd;padding: 10px}
        .t-2em{font-size: 2em}
        .t-1-5em{font-size: 1.5em}


        .title-slogan {
            float: center !important;
            max-width: 400px;
            background-color: #347FD6;
            padding: 10px 0 10px 0;
            -webkit-transform: rotate(-2deg);
            -moz-transform: rotate(-2deg);
            -ms-transform: rotate(-2deg);
            -o-transform: rotate(-2deg);
            transform: rotate(-2deg);
            margin-right: 10%;
            margin-left: 10%;
            margin-top: 40px;
            margin-bottom: 80px;
            margin: 0 auto;
        }
        .title-slogan h3 {
            float: center !important;
            text-align: center !important;
            color: #fff;
            padding: 0 10px 0 10px;
            -webkit-transform: rotate(2deg);
            -moz-transform: rotate(2deg);
            -ms-transform: rotate(2deg);
            -o-transform: rotate(2deg);
            transform: rotate(2deg);
        }
        .title-slogan-inverse {
            float: center !important;
            max-width: 400px;
            background-color: #347FD6;
            padding: 10px 0 10px 0;
            -webkit-transform: rotate(2deg);
            -moz-transform: rotate(2deg);
            -ms-transform: rotate(2deg);
            -o-transform: rotate(2deg);
            transform: rotate(2deg);
            margin-right: 10%;
            margin-left: 10%;
            margin-top: 40px;
            margin-bottom: 80px;
            margin: 0 auto;
        }
        .title-slogan-inverse h3 {
            float: center !important;
            text-align: center !important;
            color: #fff;
            padding: 0 10px 0 10px;
            -webkit-transform: rotate(-2deg);
            -moz-transform: rotate(-2deg);
            -ms-transform: rotate(-2deg);
            -o-transform: rotate(-2deg);
            transform: rotate(-2deg);
        }
    </style>
    <script src="https://use.fontawesome.com/99cfb17603.js"></script>
</head>
<body>
<table id="body">
    <caption class="t-blue-cuautla t-left">Confirmación Call Center GRUPO</caption>
    <table class="t-logo">
        <tbody>
        <tr>
            <td><img src="img/logo_square_cuautla.png" alt="logo"></td>
        </tr>
        </tbody>
    </table>
    <table>
        <tbody>
        <tr>
            <td><img src="img/header.png" alt="header"></td>
        </tr>
        <tr>
            <td class="t-center t-red"><h1>Confirmación de la reservación</h1></td>
        </tr>
        </tbody>
    </table>
    <table>
        <thead>
        </thead>
        <tbody>
        <tr>
            <td>
                <p>Código de reserva:</p>
                <p>Fecha de salto: @{{fecha}} a las @{{hora}} hrs. </p>
                <p>A nombre de:</p>
                <p>Tipo de salto: 17,000 ft. <strong>PREMIUM</strong></p>
                <p>Núm. de personas:</p>
            </td>
        </tr>
        </tbody>
    </table>
    <table class="bg-yellow">
        <tbody>
        <tr>
            <td><p class="t-red t-center">Indispensable presentar el día del salto original y copia de identificación oficial</p></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30 with-border">
        <thead>
        <tr>
            <th>Nombre Completo</th>
            <th>Importe</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>test</td>
            <td>$400 MXN</td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30 with-border bg-gray">
        <thead>
        <tr>
            <th class="caption t-lightblue" colspan="2"><h3>Detalle de pagos realizados</h3></th>
        </tr>
        </thead>
        <thead>
        <tr>
            <th>Fecha</th>
            <th>Refencia</th>
            <th>Tipo de movimiento</th>
            <th>Importe</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>test</td>
            <td>$400 MXN</td>
            <td>test</td>
            <td>$400 MXN</td>
        </tr>
        </tbody>
    </table>
    <table class="bg-yellow margin-top-30">
        <tbody>
        <tr>
            <td><p class="t-red t-center padding-lr20">En caso de haber realizado un depósito o transferencia bancaria, presentar tu ficha de pago el día de tu salto.</p></td>
        </tr>
        </tbody>
    </table>
    <table class="bg-red margin-top-10">
        <tbody>
        <tr>
            <td><p class="t-white t-center t-justify padding-lr20">Recuerda que si alguno de tus acompañantes se anima a saltar sin tener reservación, pagara el precio normal, actualmente de $3,200 MXN. El precio de reservación sólo aplica con la ficha de depósito o pago en línea.</p></td>
        </tr>
        <tr>
            <td><p class="t-white t-center t-justify padding-lr20">Los depósitos no son reembolsables, podemos hacer modificaciones en cuanto fecha y horario siempre y cuando sea con una anticipación mínima de 48 hrs. En el único caso que podemos reembolsar los depósitos será debido a una cancelación de nuestra parte.</p></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="title-slogan"><h3>Para liquidar tu salto:</h3></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-20">
        <tbody>
        <tr>
            <td class="padding-lr20">
                <p>Te esperamos una hora antes de la hora de tu reservación</p>
                <p>Para la liquidación del pago (en la zona de salto), aceptamos:</p>
                <ul class="">
                    <li>Efectivo</li>
                    <li>Tarjeta de crédito y débito (Visa, Visa Electrón, Master Card y American Express <strong><ins>"sin cargo adicional"</ins></strong>)</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="title-slogan-inverse"><h3>Servicios de Video o Foto</h3></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td><strong>Video de  mano:</strong></td>
            <td class="padding-lr20"><strong>$1,000 MXN</strong></td>
        </tr>
        <tr>
            <td><strong>Foto y Video con Camarógrafo Profesional:</strong></td>
            <td class="padding-lr20"><strong>$1,400 MXN</strong></td>
        </tr>
        <tr>
            <td><strong>Paquete Gold (los dos anteriores):</strong></td>
            <td class="padding-lr20"><strong>$1,900 MXN</strong></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td>Entrega en USB para cualquiera de las tres opciones (editado y musicalizado)</td>
        </tr>
        </tbody>
    </table>
    <table class="bg-yellow margin-top-30">
        <tbody>
        <tr>
            <td><p class="t-red t-center padding-lr20">Este servicio es opcional, NO está incluido en el precio del salto tándem</p></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="padding-lr20">
                <h3>¿Tienes una GO PRO?</h3>
                <ul>
                    <li>$500 MXN (pago en efectivo)</li>
                    <li>¡Nosotros la llevamos! por tu seguridad, ningún estudiante puede llevar nada en las manos durante la caída libre, el instructor la llevará por ti.</li>
                    <li>Servicio Individual</li>
                </ul>
                <p>Más información de los servicios multimedia: <a href="">Click aquí</a></p>
            </td>
            <td><img src="img/camera.jpg" alt="camera"></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="title-slogan"><h3>Restricciones</h3></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="padding-lr20">
                <p>Se aplican las siguientes restricciones a la hora del salto:</p>
                <ul class="text-left">
                    <li>Durante la caída libre por tu seguridad se prohíbe llevar cualquier objeto en tus manos, solamente el instructor podrá hacerlo</li>
                    <li>Peso máximo: 90 kg (incluido ropa y calsado)</li>
                    <li>Problemas de cuello o espalda</li>
                    <li>Problemas respiratorios</li>
                    <li>Gripa</li>
                    <li>Problemas cardíacos y/o hipertensión</li>
                    <li>Problemas de diabetes</li>
                    <li>Fracturas recientes</li>
                    <li>No ingerir bebidas alcohólicas antes del salto</li>
                    <li>No es permitido el acceso con alimentos o bebidas ajenas al establecimiento</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="title-slogan-inverse"><h3>¿Cómo llegar?</h3></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="padding-lr20">
                <h3><strong>SKYDIVE CUATLA</strong></h3>
                <p>Carretera Cuautla-Huitzililla, <br> Aeródromo de Cuautla, <br> Huitzililla, Morelos.</p>
            </td>
        </tr>
        <tr>
            <td>
                <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m10!1m3!1d598233.0155566792!2d-98.8943845!3d18.7062753!2m1!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ce66c454310a15%3A0xf47ad91badb2b47c!2sSkydive+Cuautla!5e0!3m2!1ses-419!2smx!4v1486952013460" width="600" height="300" frameborder="0" style="border:0" allowfullscreen></iframe>
            </td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="title-slogan"><h3>Recomendaciones</h3></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td>
                <ul>
                    <li>Llevar ropa cómoda: jeans, pants, playera cuello redondo (no tipo polo), tenis (no zapatos, zapatillas ni botas)</li>
                    <li>No consumir bebidas alcohólicas 1 día antes de tu salto</li>
                    <li>Puedes desayunar o comer como acostumbras ya que el salto no produce vértigo ni mareo</li>
                    <li>Llegar una hora antes de tu hora programada</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>
    <table class="bg-red margin-top-10">
        <tbody>
        <tr>
            <td><p class="t-white t-center t-justify padding-lr20">Los depósitos no son reembolsables, podemos hacer modificaciones en cuanto fecha y horario siempre y cuando sea con una anticipación mínima de 48 hrs. En el único caso que podemos reembolsar los depósitos será debido a una cancelación de nuestra parte.</p></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="title-slogan-inverse"><h3>¡Contáctanos!</h3></td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody class="t-lightblue padding-lr20 t-1-5em">
        <tr>
            <td><span class="fa fa-phone fa-2x" aria-hidden="true"> </span></td>
            <td>01 800 SKYDIVE <br> +52 (55) 55178529</td>
        </tr>
        <tr>
            <td><span class="fa fa-whatsapp fa-2x"> </span></td>
            <td>(55) 4236 4655</td>
        </tr>
        <tr>
            <td><span class="fa fa-globe fa-2x"> </span></td>
            <td><a href="www.skydivecuautla.com" class="t-lightblue" style="text-decoration: none">www.skydivecuautla.com</a></td>
        </tr>
        <tr>
            <td><span class="fa fa-envelope fa-2x" aria-hidden="true"> </span></td>
            <td>info@skydivecuautla.com</td>
        </tr>
        </tbody>
    </table>
    <table class="margin-top-30">
        <tbody>
        <tr>
            <td class="t-center">
                <hr style="min-width: 600px;color: #eee; margin: 0 auto;">
                <a href="" style="color: #3B5998;"><i class="fa fa-facebook-official fa-4x btn-facebook"></i></a>
                <p>¡Síguenos!</p>
                <hr style="min-width: 600px;color: #eee; margin: 0 auto;">
            </td>
        </tr>
        <tr class="t-center">
            <td><a href="">Terminos y Condiciones</a></td>
        </tr>
        </tbody>
    </table>

</table>
</body>
</html>
