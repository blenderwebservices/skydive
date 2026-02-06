<section>
    <div class="panel panel-primary">
        <div class="panel-heading"><i class="fa fa-envelope-o"></i> {{ trans('bookings.extra_info') }}</div>
        <div class="panel-body">
            <!-- Business Hours -->
            <h4 class="section-title no-margin-top">{{ trans('bookings.hours') }}</h4>
            <h6><abbr title="Phone">P:</abbr><phone>+52(55)55178529</phone><br></h6>
            <ul class="list-unstyled">
                <li><strong>{{ trans('bookings.schedule') }}</strong> 9am - 6pm</li>
            </ul>
            <h4 class="section-title no-margin-top"> {{ trans('bookings.contact') }}</h4>
            <address>
                @if($dz->id==1)
                    <strong>Skydive Cuautla</strong><br>
                    <a href="https://goo.gl/maps/DQfoArdAu9k">Carr. Tlayecac - Huitzililla, Aerodromo de Huitzililla, Huitzililla, 62720 Cuautla, MOR.</a><br>
                    Mail: <a href="#">info@skydivecuautla.com</a><br>
                @elseif($dz->id==2)
                    <strong>Skydive Puebla</strong><br>
                    <a href="https://goo.gl/maps/hCr66pxGkQ62">Av. 6 Sur de Atlixco, Aerodrómo de Atlixco, Atlixco, PUE.</a><br>
                    Mail: <a href="#">info@skydivepuebla.com</a><br>
                @else
                    <strong>Skydive PuertoEscondido</strong><br>
                    <a href="https://goo.gl/maps/HKXN1wh3vZs">Las Brisas, Playa Zicatela, 70934 Brisas de Zicatela, OAX.</a><br>
                    Mail: <a href="#">info@skydivepuertoescondido.com</a><br>
                @endif
            </address>

        </div>
    </div>
</section>