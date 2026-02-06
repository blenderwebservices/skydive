<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <title>Promoción Vete de Pinta | Skydive Cuautla</title>

    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" />
    <meta name="description" content="¿Eres universitario en la CDMX? Vete de pinta y vive la exitante experiencia de saltar en paracaídas. (transporte ida/vuelta incluido)">
    <meta name="Keywords" content="paracaidismo, paracaidas, salto en paracaidas, caida libre, salto tandem, skyjump, salto,
         diver, skydiver, skydiving, mexico, parachuting, parachute, freefall, wingsuit, dropzone, skydive, escuela de paracaidismo, dive,
         tandem, zona de salto,curso de paracaidismo,lanzarse en paracaidasad" >
    <meta name="Robots" content="all" >
    <meta http-equiv="Expires" content="0" >


    <!-- OpenGraphs TAGS -->
    <meta property="og:title" content="Vete de Pinta con Paracaidismo Cuautla"/>
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="http://www.skydivecuautla.com/"/>
    <meta property="og:image" content = "{{ asset('landings/promos/lp_opengraph_unam.png') }}"/>
    <meta property="og:site_name" content="Skydive Cuautla"/>
    <meta property="og:description" content="¿Eres universitario en la CDMX? Vete de pinta y vive la exitante experiencia de saltar en paracaídas. (transporte ida/vuelta incluido)"/>
    <meta property="og:locale" content="es_LA"/>
    <meta property="og:locale:alternate" content="en_US"/>

    @include('parts.google.analytics_script')
</head>
<body>
<div class="container height-full">
    <div class="row" style="margin-top: 50px">
        <div class="col-lg-8 col-sm-12 col-xs-12">
            <img src="{{ asset('landings/promos/lp_unam_tandem_img.png') }}" alt="Promoción Vete de Pinta" usemap="#Map" class="img img-responsive hidden-sm hidden-xs">
            <a href="https://goo.gl/maps/vv79LXSCvc22"> <div id="pos1"></div></a>
            <a href="tel:55178529"> <div id="pos2"></div></a>
            <img src="{{ asset('landings/promos/lp_unam_tandem_img_mobile.png') }}" alt="Promoción Vete de Pinta para Moviles" usemap="#Map2" class="img img-responsive hidden-md hidden-lg">
            <a href="{{ route('home') }}"> <div id="mpos1"></div></a>
            <a href="tel:55178529"> <div id="mpos2"></div></a>
            <a href="https://goo.gl/maps/vv79LXSCvc22"> <div id="mpos3"></div></a>
            <!--<div class="well" style="background-color: transparent;color: white;border: transparent">
                <small class="text-muted">
                    <ol style="">
                        <li>Promoción válida solo en el salto "T-JUMP" a 13,000 pies de altura.</li>
                        <li>Lugar de salida: Metro Universidad (<a href="https://goo.gl/maps/K7HYWDESjat">ver ubicación</a>).</li>
                    </ol>
                    <ul style="">
                        <li>No aplica con otras promociones.</li>
                        <li>Peso límite de 90 Kg.</li>
                        <li>Cupos límitados.</li>
                    </ul>
            <img src="{{ asset('img/logos/cuautla/logo_plane_cuautla_white.png') }}"  class="logo-cuautla">
                </small>
            </div>
            -->
        </div>
        <div class="col-lg-4 col-sm-12 col-xs-12">
            <div class="row">
                <h4 class="pull-right hidden-sm hidden-xs">
                    <a href="{{route('home')}}" style="color: white;text-decoration: underline">
                        Ir a página principal
                    </a>
                </h4>
            </div>
            <!--<div class="row">
                <div class="text-center" style="color: white;font-weight: bolder">
                    <h4>RESERVA TU LUGAR AL</h4>
                    <h4><i class="fa fa-phone"></i> 5517.8529 / 01-800-SKYDVE</h4>
                    <h4><i class="fa fa-whatsapp"></i> 55 4236 4655</h4>
                </div>
            </div>
            -->
            <div class="well">
                @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="flash-message">
                    @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                        @if(Session::has('alert-' . $msg))

                            <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                        @endif
                    @endforeach
                </div> <!-- end .flash-message -->
                <h3 class="title">
                    ¡Solicita información ahora!
                </h3>
                <form role="form" method="POST" action="{{ route('landing.unam.do') }}">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <input type="text" required="required" class="form-control" id="inputName" name="inputName" aria-describedby="emailHelp" placeholder="Nombre (s)">
                    </div>
                    <div class="form-group">
                        <input type="text" required="required" class="form-control" id="inputLastName" name="inputLastName" aria-describedby="emailHelp" placeholder="Apellido (s)">
                    </div>
                    <div class="form-group">
                        <select name="inputGender" required="required" id="inputGender" class="form-control">
                            <option>Seleccione Género</option>
                            <option value="H">Hombre</option>
                            <option value="M">Mujer</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <input type="email" class="form-control" id="inputEmail" name="inputEmail" placeholder="Correo Electrónico">
                    </div>
                    <div class="form-group">
                        <input type="text" required="required" class="form-control" id="inputPhone" name="inputPhone" placeholder="+52(55)1234.5678">
                    </div>
                    <div class="form-group">
                        <select required="required" id="inputAge" name="inputAge" class="form-control">
                        </select>
                    </div>
                    <!--
                    <div class="form-group">
                        <select id="inputState" name="inputState" class="form-control">
                        </select>
                    </div>

                    <div class="form-group">
                        <textarea class="form-control" id="exampleTextarea" rows="3" placeholder="Comentarios Adicionales"></textarea>
                    </div>
                    <div class="form-group">
                        <small id="fileHelp" class="form-text text-muted">
                            <ol style="color: red;">
                                <li>Promoción válida solo en el salto "T-JUMP" a 13,000 pies de altura.</li>
                                <li>Lugar de salida: Metro Universidad (<a href="https://goo.gl/maps/K7HYWDESjat">ver ubicación</a>).</li>
                            </ol>
                            <h5>Restricciones</h5>
                            <ul style="color: red;">
                                <li>No aplica con otras promociones.</li>
                                <li>Peso límite de 90 Kg.</li>
                                <li>Cupos límitados.</li>
                            </ul>
                        </small>
                    </div>
                    -->
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="checkbox" name="inputSubscribe" class="form-check-input">
                                Deseo enterarme de las promociones en saltos en paracaídas
                            </label>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">Enviar</button>
                    </form>


            </div>

            <div class="row text-center" style="padding-bottom: 20px;">
                <h4>Síguenos en las redes sociales:</h4>
                <div class="col-xs-4"><a href="https://www.instagram.com/skydivecuautla/"><i style="color: #125688;" class="fa fa-2x fa-instagram" aria-hidden="true"></i></a></div>
                <div class="col-xs-4"><a href="https://www.youtube.com/user/THEskydivecuautla"><i style="color: #3b5998;" class="fa fa-2x fa-facebook-official" aria-hidden="true"></i></a></div>
                <div class="col-xs-4"><a href="https://www.facebook.com/SkydiveCuautla/"><i style="color: #cd201f;" class="fa fa-2x fa-youtube" aria-hidden="true"></i></a></div>
            </div>
        </div>
    </div>
</div>
<script
        src="https://code.jquery.com/jquery-3.2.1.min.js"
        integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
        crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" title="default">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" title="default">

<style>
    .height-full {
        height: 100vh;
    }

    body{
        background-color: transparent;
    }

    html{
        background: url({{ asset('landings/promos/lp_unam_bg_img.png') }}) no-repeat center center fixed;
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
        background-size: cover;
    }

    .logo-cuautla {
        position: fixed;
        top:0;
        left: 0;
        padding-top: 20px;
        padding-left: 20px;
    }
    /*
     IMGMAP
    */

    #pos1{
        position:absolute;
        width:50%;
        height:100px;
        bottom: 0;
        top: auto;
        right: auto;
        left: 0;
    }
    #pos2{
        position:absolute;
        width:50%;
        height:100px;
        bottom: 0;
        right: 0;
        left: auto;
        top: auto;
    }
    #pos1:hover, #pos2:hover{
    }

    #mpos1{
        position:absolute;
        width:100%;
        height:100px;
        bottom: auto;
        top: 0;
    }
    #mpos2{
        position:absolute;
        width:100%;
        height:100px;
        bottom: 20%;
        top: auto;
    }
    #mpos3{
        position:absolute;
        width:100%;
        height:100px;
        bottom: 50px;
        right: 0;
        left: auto;
        top: auto;
    }
    #mpos1:hover, #mpos2:hover, #mpos3:hover{
    }

</style>
<script>
    window.onload = function() {
        var select = document.getElementById("inputState");
        var inputAge = document.getElementById("inputAge");
        var options = [
            "Ciudad de México - CDMX",
            "Aguascalientes",
            "Baja California",
            "Baja California Sur",
            "Campeche",
            "Chiapas",
            "Chihuahua",
            "Coahuila",
            "Colima",
            "Durango",
            "Guanajuato",
            "Guerrero",
            "Hidalgo",
            "Jalisco",
            "Estado de México",
            "Michoacán",
            "Morelos",
            "Nayarit",
            "Nuevo León",
            "Oaxaca",
            "Puebla",
            "Querétaro",
            "Quintana Roo",
            "San Luis Potosí",
            "Sinaloa",
            "Sonora",
            "Tabasco",
            "Tamaulipas",
            "Tlaxcala",
            "Veracruz",
            "Yucatán",
            "Zacatecas"];

         var ageOptions = [
                 ["0","Seleccione Edad"],
                 ["18-65","18 - 25 años"],
                 ["26-40","26 - 40 años"],
                 ["40-64","40 - 64 años"],
                 ["65+","65 o más años"]
         ];
        /*for(var i = 0; i < options.length; i++) {
            var opt = options[i];
            var el = document.createElement("option");
            el.textContent = opt;
            el.value = opt;
            select.appendChild(el);
        }*/

        for(var j = 0; j < ageOptions.length; j++) {
            var opt = ageOptions[j];
            var op= document.createElement("option");
            op.textContent = opt[1];
            op.value = opt[0];
            inputAge.appendChild(op);
        }
    };

</script>
</body>
</html>
