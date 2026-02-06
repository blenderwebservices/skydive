@extends('layouts.main')

@section('title', 'Boogie')

@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">Boogie</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('messages.home') }}</a></li>
                <li class="active">Boogie</li>
            </ol>
        </div>
    </header>
    <header class="top-image-boogie ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            @include('parts.experimentados.sidebar')

                    <!-- CONTENT -->
            <div class="col-md-9">

                <div class="row">

                    <!-- BOOGIE BLOCK -->
                    <div class="col-log-12 text-justify" id="boogie">
                        <div class="row text-center">
                            <img src="{{ asset('img/boogie/NY2017/Boogie_web2.png') }}" class="img-responsive" alt="Boogie Logo">
                        </div>
                        <div class="row">
                            <div class="col-lg-12 text-center alert alert-success">
                                <p class="lead"> Te has Registrado Satisfactoriamente! / You have been successfully registered</p>
                                <p class="lead"> Ahora procede a realizar tu pago! / Now you can proceed with your payment </p>
                            </div>

                            <div class="col-lg-12 text-center">
                                <p> El Fee Tiene un Costo de 110 USD (Haga click en el boton de Paypal)</p>
                                <p> Cost of the Fee: 110 USD (Click on the Paypal button)</p>

                                <form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
                                    <input type="hidden" name="cmd" value="_s-xclick">
                                    <input type="hidden" name="hosted_button_id" value="LVMRH6BFAVRBG">
                                    <table width="100%">
                                        <tr>
                                            <td>
                                                <input type="hidden" name="on0" value="Payment options">Payment options
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center">
                                                <select name="os0">
                                                    <option value="Boogie Fee">Boogie Fee $110.00 USD</option>
                                                    <option value="Boogie Fee + 25 jumps combo">Boogie Fee + 25 jumps combo $790.00 USD</option>
                                                </select> 
                                                
                                            </td>
                                        </tr>
                                    </table>
                                    <br />
                                    <br />
                                    <input type="hidden" name="currency_code" value="USD">
                                    <input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_paynowCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
                                    <img alt="" border="0" src="https://www.paypalobjects.com/es_XC/i/scr/pixel.gif" width="1" height="1">
                                </form>
                            </div>
                        </div>

                    </div>
                </div>


                <hr class="dotted">

                <section class="margin-bottom">

                </section>
            </div>

        </div>
    </div>

    <!-- NEW PAYPAL 100 USD JUMP / 750 25 JUMPS -

    <!-- END NEW PAYPAL -->




@endsection