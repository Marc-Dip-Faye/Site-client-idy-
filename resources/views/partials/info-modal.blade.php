<!-- ================= INFOS LÉGALES ================= -->
<div class="layer" id="infoOverlay" role="dialog" aria-modal="true" aria-label="{{ __('Informations') }}" aria-hidden="true">
  <div class="scrim" data-close></div>
  <div class="sheet" tabindex="-1">
    <div class="sheet-handle" aria-hidden="true"></div>
    <button class="sheet-close" id="infoClose" aria-label="{{ __('Fermer') }}"><svg class="ic"><use href="#i-x"/></svg></button>
    <div class="sm-body">
      <h3 id="infoTitle">{{ __('Conditions de réservation') }}</h3>
      <div id="infoBody"></div>
    </div>
  </div>
</div>
