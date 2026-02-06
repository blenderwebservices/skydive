<ul class="nav navbar-nav">

    <!-- HOME DROPDOWN -->
    <li class=""><a href="{{ route('home') }}">{{ trans('titles.home') }}</a></li>

    <!-- FIRST JUMP -->
    <li class=""><a href="{{ route('primersalto') }}">{{ trans('titles.fjump') }}</a></li>

    <!-- SKYDIVE UNIVERSITY -->
    <li class=""><a href="{{ route('skydiveuniversity') }}">{{ trans('titles.skuni') }}</a></li>

    <!-- EXPERIENCED JUMPERS -->
    <li class=""><a href="{{ route('experimentados') }}">{{ trans('titles.divers') }}</a></li>

    <!-- DROPZONE -->
    <li class=""><a href="{{ route('instalaciones') }}">{{ trans('titles.facilities') }}</a></li>

    <!-- SERVICES -->
    <li class=""><a href="{{ route('servicios') }}">{{ trans('titles.services') }}</a></li>

    <!-- CONTACT US -->
    <li class=""><a href="{{ route('contacto') }}" >{{ trans('titles.contact') }}</a></li>

    <li class="" id="btn-reservas">
        <button class="button button-glow button-rounded button-primary" style="vertical-align: middle; margin-top: 5px; margin-bottom: 5px;"> {{ trans('titles.booknow') }} </button>
    </li>

</ul>