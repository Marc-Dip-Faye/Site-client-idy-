@if (! empty($photosLightbox))
  <div class="lightbox" id="photoLightbox" role="dialog" aria-modal="true" aria-label="Galerie photo" aria-hidden="true">
    <div class="lb-head">
      <span class="lb-count" id="lbCount">1 / {{ count($photosLightbox) }}</span>
      <button type="button" class="lb-btn" id="lbClose" aria-label="Fermer la galerie"><svg class="ic"><use href="#i-x"/></svg></button>
    </div>
    <div class="lb-stage" id="lbStage">
      @if (count($photosLightbox) > 1)
        <button type="button" class="lb-btn lb-nav lb-prev" id="lbPrev" aria-label="Photo précédente"><svg class="ic rotate-180"><use href="#i-arrow"/></svg></button>
      @endif
      <img id="lbImage" src="{{ $photosLightbox[0]['url'] }}" alt="{{ $photosLightbox[0]['alt'] }}">
      @if (count($photosLightbox) > 1)
        <button type="button" class="lb-btn lb-nav lb-next" id="lbNext" aria-label="Photo suivante"><svg class="ic"><use href="#i-arrow"/></svg></button>
      @endif
    </div>
    <p class="lb-caption" id="lbCaption">{{ $photosLightbox[0]['legende'] ?? $photosLightbox[0]['alt'] }}</p>
  </div>
  <script type="application/json" id="lightboxData">@json($photosLightbox)</script>
@endif
