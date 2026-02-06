<div class="col-md-3">
    <section class="margin-top">
        <h6 style="margin-bottom: 5px;margin-top: 10px;"> {{ trans('titles.submenu') }}</h6>

        <ul class="sidebar-nav animated fadeIn">
            <li>
                <a class="collapsed" href=" {{  route('skydiveuniversity.certificaciones') }}" >{{ trans('skyuni.certifications') }}</a>
            </li>
            <li>
                <a class="collapsed" href="{{ route('skydiveuniversity.niveles') }}">{{ trans('skyuni.levels') }}</a>
            </li>
            <li>
                <a class="collapsed" href="{{ route('skydiveuniversity.seguridad') }}">{{ trans('skyuni.security') }}</a>
            </li>
            <li>
                <a class="collapsed" href="{{ route('skydiveuniversity.contacto') }}">{{ trans('skyuni.contact') }}</a>
            </li>

        </ul>
    </section>
</div>