<div id="back-top"> <!-- BACK TOP BUTTON -->
    <a href="#header"><i class="fa fa-chevron-up"></i></a>
</div>

<!-- Scripts -->
<script type="text/javascript">
    document.getElementById("btn-reservas").onclick = function () {
        location.href = "{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), '/reservaciones/1/salto') }}";
    };
</script>

<script src="{{ asset('js/vendors.js') }}"></script>

<!-- Syntaxhighlighter -->
<script src="{{ asset('js/syntaxhighlighter/shCore.js') }}"></script>
<script src="{{ asset('js/syntaxhighlighter/shBrushXml.js') }}"></script>
<script src="{{ asset('js/syntaxhighlighter/shBrushJScript.js') }}"></script>

<script src="{{ asset('js/app.min.js') }}"></script>
<script src="{{ asset('js/index.min.js') }}"></script>
