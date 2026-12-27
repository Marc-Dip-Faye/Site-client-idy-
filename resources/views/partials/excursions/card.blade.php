@php
  $indice = $index ?? 0;
  $nomExcursion = __($excursion->nom);
  $resumeExcursion = filled($excursion->resume) ? __($excursion->resume) : null;
  $localisationExcursion = filled($excursion->localisation) ? __($excursion->localisation) : $excursion->region;
@endphp
<article class="xcard reveal" style="--d:{{ min($indice * 50, 250) }}ms" data-slug="{{ $excursion->slug }}">
  <a class="xcard-link" href="{{ route('excursions.show', $excursion->slug) }}" aria-label="{{ __('Voir la fiche de :nom', ['nom' => $nomExcursion]) }}"></a>
  <div class="xmedia img-frame {{ $excursion->photo ? '' : 'img-ready' }}">
    @if ($excursion->photo)
      <img
        data-img
        src="{{ $excursion->photoPourLargeur(640) }}"
        srcset="{{ $excursion->photoPourLargeur(480) }} 480w, {{ $excursion->photoPourLargeur(800) }} 800w, {{ $excursion->photoPourLargeur(1200) }} 1200w"
        sizes="(max-width: 639px) 94vw, (max-width: 1023px) 46vw, 370px"
        alt="{{ __($excursion->texteAlternatifPhoto()) }}"
        width="800"
        height="500"
        @if ($indice < 2) fetchpriority="high" @else loading="lazy" @endif
        decoding="async">
      <svg class="scene img-fallback" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
    @else
      <svg class="scene" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
      <span class="absolute bottom-3 right-3 z-[2] px-2.5 py-1 rounded-full bg-[#0C1F26]/70 backdrop-blur-sm text-mist text-[10.5px] font-medium">{{ __('Photo à venir') }}</span>
    @endif

    @if (filled($excursion->badge))
      <span class="xbadge">{{ __($excursion->badge) }}</span>
    @endif

    <button class="favbtn" type="button" data-fav="{{ $excursion->slug }}" aria-label="{{ __('Ajouter :nom aux favoris', ['nom' => $nomExcursion]) }}" aria-pressed="false">
      <svg class="ic"><use href="#i-heart"/></svg>
    </button>

    <span class="xcattag"><i></i>{{ $excursion->categorie?->nomCourt() ?? __('Excursion') }}</span>

    @if ($excursion->note !== null && (float) $excursion->note > 0)
      <span class="xrate-pill" aria-label="{{ __('Note :note sur 5', ['note' => $excursion->note_formate]) }}">
        <svg class="ic st"><use href="#i-star"/></svg>{{ $excursion->note_formate }}
        @if ($excursion->avis_count > 0)<em>({{ $excursion->avis_count }})</em>@endif
      </span>
    @endif
  </div>

  <div class="xbody">
    <p class="xloc"><svg class="ic"><use href="#i-pin"/></svg>{{ $localisationExcursion }}</p>
    <h3>{{ $nomExcursion }}</h3>
    @if (filled($resumeExcursion))
      <p class="xresume">{{ $resumeExcursion }}</p>
    @endif
    <div class="xmeta">
      <span><svg class="ic"><use href="#i-clock"/></svg>{{ $excursion->duree?->label() ?? '—' }}</span>
      <span><svg class="ic"><use href="#i-users"/></svg>{{ __(':max pers. max', ['max' => $excursion->groupe_max]) }}</span>
      @if (filled($excursion->niveau))
        <span><svg class="ic"><use href="#i-compass"/></svg>{{ __($excursion->niveau) }}</span>
      @endif
    </div>
    <div class="xfoot">
      <a class="btn btn-p btn-s w-full" href="{{ route('excursions.show', $excursion->slug) }}">{{ __('Découvrir cette sortie') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</article>
