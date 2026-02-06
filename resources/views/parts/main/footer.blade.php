<aside id="footer-widgets" class="hidden-print">
    <div class="container">
        <div class="row">
            <!-- SITEMAP AND SUBSCRIBE -->
            <div class="col-md-4">
                <h3 class="footer-widget-title">{{ trans('titles.ft_sitemap') }}</h3>
                <ul class="list-unstyled two_cols">
                    <li class=""><a href="{{ route('home') }}">{{ trans('titles.home') }}</a></li>
                    <li class=""><a href="{{ route('primersalto') }}">{{ trans('titles.fjump') }}</a></li>
                    <li class=""><a href="{{ route('skydiveuniversity') }}">{{ trans('titles.skuni') }}</a></li>
                    <li class=""><a href="{{ route('experimentados') }}">{{ trans('titles.divers') }}</a></li>
                    <li class=""><a href="{{ route('instalaciones') }}">{{ trans('titles.facilities') }}</a></li>
                    <li class=""><a href="{{ route('servicios') }}">{{ trans('titles.services') }}</a></li>
                    <li class=""><a href="{{ route('contacto') }}" >{{ trans('titles.contact') }}</a></li>
                    <li class=""><a href="{{ route('reservas') }}" >{{ trans('titles.booknow') }}</a></li>
                </ul>

                <h3 class="footer-widget-title">{{ trans('titles.ft_subscribe') }}</h3>
                <p>{{ trans('titles.ft_subscribe_text') }}</p>
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="{{ trans('titles.ft_email') }}">
                    <span class="input-group-btn">
                        <button class="btn btn-ar btn-primary" type="button">{{ trans('titles.ft_subscribe') }}</button>
                    </span>
                </div>
            </div>

            <!-- UPCOMING EVENTS -->
            <div class="col-md-4">
                <div class="footer-widget">
                    <h3 class="footer-widget-title">{{ trans('titles.events') }}</h3>
                    <div class="media">
                        <a class="pull-left" href="{{ route('boogies.main') }}"><img class="media-object" src="{{ asset('img/boogie/boogie_promo_small.jpg') }}" width="75" height="75" alt="Boogie Img"></a>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="{{ route('boogies.main') }}">Boogie Año Nuevo 2015 </a></h4>
                            <small>27 Dic 2015 - 02 Ene 2016 </small>
                        </div>
                    </div>
                    <div class="media">
                        <a class="pull-left" href="{{ route('boogies.main') }}"><img class="media-object" src="{{ asset('img/boogie/SS2016/SS_small_banner.jpg') }}" width="75" height="75" alt="Boogie Img"></a>
                        <div class="media-body">
                            <h4 class="media-heading"><a href="{{ route('boogies.main') }}">Boogie Semana Santa 2016 </a></h4>
                            <small>21 Mar 2016 - 27 Mar 2016 </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RECENT JUMPS -->
            <div class="col-md-4">
                <div class="footer-widget">
                    <h3 class="footer-widget-title">{{ trans('titles.partners') }} </h3>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6">
                            <a href="{{ route('boogies.main') }}" class="thumbnail"><img src="{{ asset('img/thumbnails/boogie_promo.jpg') }}" class="img-responsive" alt="Boogie Promo"></a>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6">
                            <a href="{{ route('primersalto.precios') }}" class="thumbnail"><img src="{{ asset('img/thumbnails/camerajump.jpg') }}" class="img-responsive" alt="Camera Jump"></a>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6">
                            <a href="http://www.skydivepuebla.com/" class="thumbnail"><img src="{{ asset('img/thumbnails/logo_puebla.jpg') }}" class="img-responsive" alt="Logo Puebla"></a>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6">
                            <a href="{{ route('experimentados') }}" class="thumbnail"><img src="{{ asset('img/thumbnails/pro_skydiver.jpg') }}" class="img-responsive" alt="Pro Divers"></a>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- row -->
    </div> <!-- container -->
</aside> <!-- footer-widgets -->
<footer id="footer">
    <p>&copy; 2016 <a href="{{ route('home') }}">{{ trans('titles.main') }}</a>. {{ trans('titles.copyrights') }}. <a href="{{ route('avisoPrivacidad') }}">{{ trans('titles.termsAndConditions') }}</a></p>
</footer>