@php
  $indice = $index ?? 0;
@endphp
<article class="xcard reveal" style="--d:{{ min($indice * 50, 250) }}ms" data-slug="{{ $excursion->slug }}">
  <a class="xcard-link" href="{{ route('excursions.show', $excursion->slug) }}" aria-label="Voir la fiche de {{ $excursion->nom }}"></a>
  <div class="xmedia img-frame {{ $excursion->photo ? '' : 'img-ready' }}">
    @if ($excursion->photo)
      <img
        data-img
        src="{{ $excursion->photoPourLargeur(640) }}"
        srcset="{{ $excursion->photoPourLargeur(480) }} 480w, {{ $excursion->photoPourLargeur(800) }} 800w, {{ $excursion->photoPourLargeur(1200) }} 1200w"
        sizes="(max-width: 639px) 94vw, (max-width: 1023px) 46vw, 370px"
        alt="{{ $excursion->texteAlternatifPhoto() }}"
        width="800"
        height="500"
        @if ($indice < 2) fetchpriority="high" @else loading="lazy" @endif
        decoding="async">
      <svg class="scene img-fallback" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
    @else
      <svg class="scene" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
      <span class="absolute bottom-3 right-3 z-[2] px-2.5 py-1 rounded-full bg-[#0C1F26]/70 backdrop-blur-sm text-mist text-[10.5px] font-medium">Photo à venir</span>
    @endif

    @if (filled($excursion->badge))
      <span class="xbadge">{{ $excursion->badge }}</span>
    @endif

    <button class="favbtn" type="button" data-fav="{{ $excursion->slug }}" aria-label="Ajouter {{ $excursion->nom }} aux favoris" aria-pressed="false">
      <svg class="ic"><use href="#i-heart"/></svg>
    </button>

    <span class="xcattag"><i></i>{{ $excursion->categorie?->nomCourt() ?? 'Excursion' }}</span>

    @if ($excursion->note !== null && (float) $excursion->note > 0)
      <span class="xrate-pill" aria-label="Note {{ $excursion->note_formate }} sur 5">
        <svg class="ic st"><use href="#i-star"/></svg>{{ $excursion->note_formate }}
        @if ($excursion->avis_count > 0)<em>({{ $excursion->avis_count }})</em>@endif
      </span>
    @endif
  </div>

  <div class="xbody">
    <p class="xloc"><svg class="ic"><use href="#i-pin"/></svg>{{ $excursion->localisation ?: $excursion->region }}</p>
    <h3>{{ $excursion->nom }}</h3>
    @if (filled($excursion->resume))
      <p class="xresume">{{ $excursion->resume }}</p>
    @endif
    <div class="xmeta">
      <span><svg class="ic"><use href="#i-clock"/></svg>{{ $excursion->duree?->label() ?? '—' }}</span>
      <span><svg class="ic"><use href="#i-users"/></svg>{{ $excursion->groupe_max }} pers. max</span>
      @if (filled($excursion->niveau))
        <span><svg class="ic"><use href="#i-compass"/></svg>{{ $excursion->niveau }}</span>
      @endif
    </div>
    <div class="xfoot">
      <a class="btn btn-p btn-s w-full" href="{{ route('excursions.show', $excursion->slug) }}">Découvrir cette sortie <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</article>
