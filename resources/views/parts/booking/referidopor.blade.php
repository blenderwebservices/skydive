@if(isset($ref))
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary">
                <div class="panel-body text-center">
                    <h4 style="margin: 0;"><small>Invitado por </small>{{ $ref->org_name }}</h4>
                    <h4 style="margin: 0;">
                        @if(true)
                             <small style="color: darkred;">
                                Todas las personas de esta reservación bonificarán a {{ $ref->org_name }}
                            </small>
                        @else
                            <small style="color: darkred;">
                                De la cantidad de personas que selecciones, solo tú bonificas a {{ $ref->org_name }}, el resto
                                te bonifican a ti.
                            </small>
                        @endif
                    </h4>
                </div>
            </div>
        </div>
    </div>
@endif
