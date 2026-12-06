@php($indice = $index ?? 0)
<article class="xcard reveal" style="--d:{{ min($indice * 60, 300) }}ms" data-slug="{{ $excursion->slug }}">
  <a class="xcard-link" href="{{ route('excursions.show', $excursion->slug) }}" aria-label="Voir la fiche de {{ $excursion->nom }}"></a>
  <div class="xmedia">
    @if ($excursion->photo)
      <img src="{{ $excursion->photoPourLargeur(480) }}" srcset="{{ $excursion->photoPourLargeur(480) }} 480w, {{ $excursion->photoPourLargeur(900) }} 900w" sizes="(max-width: 639px) 46vw, (max-width: 1023px) 44vw, 360px" alt="{{ $excursion->texteAlternatifPhoto() }}" width="640" height="480" loading="lazy" decoding="async">
    @else
      <svg class="scene" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
    @endif
    @if (filled($excursion->badge))
      <span class="xbadge">{{ $excursion->badge }}</span>
    @endif
    <button class="favbtn" type="button" data-fav="{{ $excursion->slug }}" aria-label="Ajouter {{ $excursion->nom }} aux favoris" aria-pressed="false">
      <svg class="ic"><use href="#i-heart"/></svg>
    </button>
    <span class="xcattag"><i></i>{{ $excursion->categorie?->nomCourt() ?? 'Excursion' }}</span>
  </div>
  <div class="xbody">
    <h3>{{ $excursion->nom }}</h3>
    <p class="xloc"><svg class="ic"><use href="#i-pin"/></svg>{{ $excursion->localisation ?: $excursion->region }}</p>
    <div class="xmeta">
      <span><svg class="ic"><use href="#i-clock"/></svg>{{ $excursion->duree?->label() ?? '—' }}</span>
      <span><svg class="ic"><use href="#i-users"/></svg>{{ $excursion->groupe_max }} pers. max</span>
      @if ((float) $excursion->note > 0)
        <span class="xrate"><svg class="ic st"><use href="#i-star"/></svg>{{ $excursion->note_formate }} <em>({{ $excursion->avis_count }})</em></span>
      @endif
    </div>
    <div class="xfoot">
      <a class="btn btn-p btn-s w-full" href="{{ route('excursions.show', $excursion->slug) }}">Découvrir le lieu</a>
    </div>
  </div>
</article>
