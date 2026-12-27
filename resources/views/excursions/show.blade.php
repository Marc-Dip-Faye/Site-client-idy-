@extends('layouts.app')

@php
    $nomExcursion = __($excursion->nom);
    $resumeExcursion = __((string) $excursion->resume);
    $localisationExcursion = filled($excursion->localisation) ? __($excursion->localisation) : $excursion->region;
    $whatsapp = preg_replace('/\D/', '', (string) ($agence['whatsapp'] ?? config('teranga.agence.whatsapp')));
    $messageWhatsApp = rawurlencode(__('Bonjour Idrisse (Baobab Free Life Travel), je souhaite des informations sur l’excursion :nom.', ['nom' => $nomExcursion]));
    $paragraphes = array_values(array_filter(preg_split('/\R{2,}/', trim((string) $excursion->description))));
    $galerie = $excursion->galeriePhotos();
    $creditCouverture = $excursion->photoCouvertureCredit();
    $creditsPhotos = $excursion->creditsPhotos();
    $photos = array_merge(
        $excursion->photo ? [[
            'url' => $excursion->photoPourLargeur(960) ?? $excursion->photo,
            'url_medium' => $excursion->photoPourLargeur(640) ?? $excursion->photo,
            'url_large' => $excursion->photoPourLargeur(1600) ?? $excursion->photo,
            'alt' => __($excursion->texteAlternatifPhoto()),
            'legende' => $excursion->photo_alt ? __($excursion->photo_alt) : null,
            'auteur' => $creditCouverture['auteur'] ?? null,
            'licence' => $creditCouverture['licence'] ?? null,
            'licence_url' => $creditCouverture['licence_url'] ?? null,
            'source' => $creditCouverture['source'] ?? null,
        ]] : [],
        array_map(fn (array $p): array => array_merge($p, [
            'alt' => __($p['alt']),
            'legende' => filled($p['legende'] ?? null) ? __($p['legende']) : null,
        ]), $galerie)
    );
    $photosHero = array_slice($photos, 0, 3);
    $photosLightbox = array_map(function (array $p): array {
        $credit = implode(' · ', array_filter([
            filled($p['auteur'] ?? null) ? '© '.$p['auteur'] : null,
            $p['licence'] ?? null,
        ]));

        return [
            'url' => $p['url_large'],
            'alt' => $p['alt'],
            'legende' => trim(implode(' — ', array_filter([$p['legende'] ?? $p['alt'], $credit]))),
        ];
    }, $photos);
@endphp

@section('page', 'excursion')
@section('title', $nomExcursion.' — Baobab Free Life Travel')
@section('description', $resumeExcursion)

@section('content')
<main id="main" class="pt-[60px] md:pt-[76px] pb-24 md:pb-20">

  <!-- Carrousel plein cadre mobile façon app native -->
  <div class="show-mobile-stage md:hidden">
    <div class="show-float-bar">
      <a class="float-circle" href="{{ route('excursions.index') }}" aria-label="{{ __('Retour aux excursions') }}">
        <svg class="ic rotate-180"><use href="#i-arrow"/></svg>
      </a>
      <div class="flex items-center gap-2">
        <button class="float-circle" type="button" data-share data-share-title="{{ $nomExcursion }} — Baobab Free Life Travel" data-share-text="{{ $resumeExcursion }}" aria-label="{{ __('Partager cette excursion') }}">
          <svg class="ic"><use href="#i-share"/></svg>
        </button>
        <button class="float-circle" type="button" data-fav="{{ $excursion->slug }}" aria-label="{{ __('Ajouter :nom aux favoris', ['nom' => $nomExcursion]) }}" aria-pressed="false">
          <svg class="ic"><use href="#i-heart"/></svg>
        </button>
      </div>
    </div>

    @if (count($photos))
      <div class="show-carousel" id="showCarousel" aria-label="{{ __('Photos de :nom', ['nom' => $nomExcursion]) }}">
        @foreach ($photos as $index => $photo)
          <figure class="show-slide img-frame" data-lightbox-open="{{ $index }}">
            <img
              data-img
              src="{{ $photo['url_medium'] }}"
              srcset="{{ $photo['url_medium'] }} 640w, {{ $photo['url'] }} 960w"
              sizes="100vw"
              alt="{{ $photo['alt'] }}"
              width="960"
              height="720"
              @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
              decoding="async">
            <svg class="scene img-fallback" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
          </figure>
        @endforeach
      </div>
      @if (count($photos) > 1)
        <div class="show-dots" id="showDots" aria-hidden="true">
          @foreach ($photos as $index => $photo)
            <i class="{{ $index === 0 ? 'active' : '' }}"></i>
          @endforeach
        </div>
        <span class="show-counter" id="showCounter">1 / {{ count($photos) }}</span>
      @endif
    @else
      <div class="relative aspect-[4/3] bg-mist2" role="img" aria-label="{{ $nomExcursion }}">
        <svg class="scene"><use href="#{{ $excursion->scene_symbol }}"/></svg>
        <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-[#0C1F26]/72 backdrop-blur-sm text-mist text-[11.5px] font-medium">{{ __('Photos du lieu à venir') }}</span>
      </div>
    @endif
  </div>

  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <!-- Fil d'Ariane desktop -->
    <nav class="crumb hidden md:flex pt-6" aria-label="{{ __('Fil d’Ariane') }}">
      <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
      <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      <a href="{{ route('excursions.index') }}">{{ __('Excursions') }}</a>
      <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      <span aria-current="page">{{ $nomExcursion }}</span>
    </nav>

    <!-- En-tête fiche -->
    <header class="mt-5 md:mt-7 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
      <div class="max-w-[720px]">
        <p class="eyebrow">{{ $excursion->categorie?->nomCourt() ?? __('Excursion') }} · {{ $excursion->region }}</p>
        <h1 class="display text-[clamp(30px,5vw,52px)]">{{ $nomExcursion }}</h1>
        <p class="text-[15.5px] md:text-[18px] text-soft leading-relaxed mt-2.5 max-w-[60ch]">{{ $resumeExcursion }}</p>
        <p class="flex items-center gap-1.5 text-[13px] text-faint mt-3">
          <svg class="ic !w-4 !h-4 text-clay"><use href="#i-pin"/></svg>
          <span>{{ $localisationExcursion }}</span>
        </p>
      </div>

      <div class="hidden md:flex items-center gap-2 shrink-0">
        <button class="btn btn-ghost btn-s" type="button" data-share data-share-title="{{ $nomExcursion }} — Baobab Free Life Travel" data-share-text="{{ $resumeExcursion }}"><svg class="ic"><use href="#i-share"/></svg>{{ __('Partager') }}</button>
        <button class="btn btn-ghost btn-s" type="button" data-fav="{{ $excursion->slug }}" aria-pressed="false"><svg class="ic"><use href="#i-heart"/></svg>{{ __('Favori') }}</button>
        <a class="btn btn-clay" href="{{ route('reservations.create', ['excursion' => $excursion->slug]) }}"><svg class="ic"><use href="#i-send"/></svg>{{ __('Demander cette sortie') }}</a>
      </div>
    </header>

    <!-- Mosaïque photo desktop -->
    @if (count($photosHero))
      <section class="place-hero-gallery hidden md:grid mt-7" aria-label="{{ __('Photos de :nom', ['nom' => $nomExcursion]) }}">
        @foreach ($photosHero as $index => $photo)
          <figure class="place-photo place-photo-{{ $index + 1 }} img-frame" data-lightbox-open="{{ $index }}">
            <img
              data-img
              src="{{ $index === 0 ? $photo['url'] : $photo['url_medium'] }}"
              srcset="{{ $photo['url_medium'] }} 640w, {{ $photo['url'] }} 960w, {{ $photo['url_large'] }} 1440w"
              sizes="{{ $index === 0 ? '(max-width: 1199px) 62vw, 760px' : '(max-width: 1199px) 36vw, 440px' }}"
              alt="{{ $photo['alt'] }}"
              width="1200"
              height="800"
              @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
              decoding="async">
            <svg class="scene img-fallback" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
            @if (filled($photo['legende']))<figcaption>{{ $photo['legende'] }}</figcaption>@endif
          </figure>
        @endforeach
        @if (count($photos) > 1)
          <button type="button" class="place-photo-count" data-lightbox-open="0" aria-label="{{ __('Ouvrir la galerie photo') }}">
            <svg class="ic"><use href="#i-photo"/></svg>{{ count($photos) }} {{ __('photos') }}
          </button>
        @endif
      </section>
    @else
      <div class="hidden md:block relative mt-7 rounded-[24px] overflow-hidden border border-line aspect-[21/8] bg-mist2" role="img" aria-label="{{ $nomExcursion }}">
        <svg class="scene"><use href="#{{ $excursion->scene_symbol }}"/></svg>
        <span class="absolute bottom-4 left-5 px-3.5 py-1.5 rounded-full bg-[#0C1F26]/72 backdrop-blur-sm text-mist text-[12px] font-medium">{{ __('Photos du lieu prochainement ajoutées par Idrisse') }}</span>
      </div>
    @endif

    <!-- Bandeau d'infos clés scannable -->
    <section class="highlight-strip mt-6 md:mt-8" aria-label="{{ __('Points clés') }}">
      <div class="hl-tile">
        <span class="tile"><svg class="ic"><use href="#i-clock"/></svg></span>
        <span><small>{{ __('Durée') }}</small><b>{{ $excursion->duree?->label() ?? __('À convenir') }}</b></span>
      </div>
      <div class="hl-tile">
        <span class="tile"><svg class="ic"><use href="#i-users"/></svg></span>
        <span><small>{{ __('Groupe') }}</small><b>{{ __('Max :max pers.', ['max' => $excursion->groupe_max]) }}</b></span>
      </div>
      <div class="hl-tile">
        <span class="tile"><svg class="ic"><use href="#i-compass"/></svg></span>
        <span><small>{{ __('Niveau') }}</small><b>{{ $excursion->niveau ? __($excursion->niveau) : __('Tous niveaux') }}</b></span>
      </div>
      @if ($excursion->note !== null && (float) $excursion->note > 0)
        <div class="hl-tile">
          <span class="tile"><svg class="ic st"><use href="#i-star"/></svg></span>
          <span><small>{{ __('Avis') }}</small><b>{{ $excursion->note_formate }} / 5 ({{ $excursion->avis_count }})</b></span>
        </div>
      @else
        <div class="hl-tile">
          <span class="tile"><svg class="ic"><use href="#i-pin"/></svg></span>
          <span><small>{{ __('Région') }}</small><b>{{ $excursion->region }}</b></span>
        </div>
      @endif
    </section>

    <!-- Corps & carte demande -->
    <div class="place-layout mt-7 md:mt-10">
      <div>
        <section class="place-section" aria-labelledby="about-title">
          <p class="eyebrow">{{ __('Découverte avec Idrisse') }}</p>
          <h2 class="font-serif text-[25px] md:text-[31px] leading-tight" id="about-title">{{ __(':nom, à votre rythme', ['nom' => $nomExcursion]) }}</h2>
          <div class="place-description mt-4">
            @forelse ($paragraphes as $paragraphe)
              <p>{{ __($paragraphe) }}</p>
            @empty
              <p>{{ $resumeExcursion }}</p>
            @endforelse
          </div>
        </section>

        @if (! empty($excursion->inclus))
          <section class="place-section" aria-labelledby="inclusions-title">
            <p class="eyebrow">{{ __('Inclus dans la sortie') }}</p>
            <h2 class="font-serif text-[24px] md:text-[28px]" id="inclusions-title">{{ __('Ce qui est prévu') }}</h2>
            <div class="flex flex-wrap gap-2 mt-4">
              @foreach ($excursion->inclus as $element)
                <span class="incl"><svg class="ic"><use href="#i-check"/></svg>{{ __($element) }}</span>
              @endforeach
            </div>
          </section>
        @endif

        <section class="place-section" aria-labelledby="practical-title">
          <p class="eyebrow">{{ __('Infos pratiques') }}</p>
          <h2 class="font-serif text-[24px] md:text-[28px]" id="practical-title">{{ __('Préparer votre départ') }}</h2>
          <div class="grid sm:grid-cols-2 gap-x-6 mt-3">
            <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-clock"/></svg></span><span><b>{{ $excursion->duree?->label() ?? __('Durée à convenir') }}</b><small>{{ __('Le rythme et les étapes s’adaptent avec Idrisse.') }}</small></span></div>
            <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-pin"/></svg></span><span><b>{{ $localisationExcursion }}</b><small>{{ __('Prise en charge définie selon votre hébergement.') }}</small></span></div>
            @if (filled($excursion->horaire_depart))
              <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-cal"/></svg></span><span><b>{{ __('Départ indicatif : :heure', ['heure' => __($excursion->horaire_depart)]) }}</b><small>{{ __('Confirmé ensemble la veille de la sortie.') }}</small></span></div>
            @endif
            <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-shield"/></svg></span><span><b>{{ __('Demande sans engagement') }}</b><small>{{ __('Aucun paiement avant confirmation d’Idrisse.') }}</small></span></div>
          </div>
        </section>

        @if (count($photos) > 1)
          <section class="place-section" id="galerie" aria-labelledby="gallery-title">
            <div class="flex items-end justify-between gap-4 mb-4">
              <div><p class="eyebrow">{{ __('En images') }}</p><h2 class="font-serif text-[24px] md:text-[28px]" id="gallery-title">{{ __('Aperçu des lieux') }}</h2></div>
              <button type="button" class="linkmore" data-lightbox-open="0">{{ __('Plein écran') }} <svg class="ic"><use href="#i-arrow"/></svg></button>
            </div>
            <div class="grid grid-cols-2 gap-3">
              @foreach ($photos as $index => $photo)
                <figure class="m-0 cursor-zoom-in" data-lightbox-open="{{ $index }}">
                  <div class="img-frame rounded-[16px] aspect-[4/3]">
                    <img data-img src="{{ $photo['url_medium'] }}" alt="{{ $photo['alt'] }}" width="640" height="480" loading="lazy" decoding="async">
                    <svg class="scene img-fallback" aria-hidden="true"><use href="#{{ $excursion->scene_symbol }}"/></svg>
                  </div>
                  <figcaption class="text-[12px] text-faint mt-1.5 px-0.5 line-clamp-2">{{ $photo['legende'] ?: $photo['alt'] }}</figcaption>
                </figure>
              @endforeach
            </div>
          </section>
        @endif

        @if (count($creditsPhotos) > 0)
          <section class="place-section" aria-labelledby="credits-title">
            <p class="eyebrow">{{ __('Attribution') }}</p>
            <h2 class="font-serif text-[20px]" id="credits-title">{{ __('Crédits photos') }}</h2>
            <ul class="mt-3 space-y-2 text-[12.5px] text-soft">
              @foreach ($creditsPhotos as $credit)
                <li class="flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5 leading-relaxed">
                  <b class="text-ink font-medium">{{ __($credit['legende']) }}</b>
                  @if (filled($credit['auteur']))
                    <span>— {{ __('par') }} {{ $credit['auteur'] }}</span>
                  @endif
                  @if (filled($credit['licence']))
                    <span>·
                      @if (filled($credit['licence_url']))
                        <a href="{{ $credit['licence_url'] }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-clay">{{ $credit['licence'] }}</a>
                      @else
                        {{ $credit['licence'] }}
                      @endif
                    </span>
                  @endif
                  @if (filled($credit['source']))
                    <span>· <a href="{{ $credit['source'] }}" target="_blank" rel="noopener noreferrer" class="text-sea font-medium hover:text-clay underline">{{ __('Source (Wikimedia Commons)') }}</a></span>
                  @endif
                </li>
              @endforeach
            </ul>
          </section>
        @endif

        <!-- Avis du public sur cette sortie -->
        <section class="place-section" id="avis-excursion" aria-labelledby="excursion-reviews-title">
          <p class="eyebrow">{{ __('Notes du public') }}</p>
          <h2 class="font-serif text-[24px] md:text-[28px]" id="excursion-reviews-title">{{ __('Avis sur :nom', ['nom' => $nomExcursion]) }}</h2>

          @if (session('avis_ok'))
            <div class="alert border-ok/30 bg-[#EFF6F2] text-ok mt-4 flex items-center gap-2.5" role="status">
              <svg class="ic !w-5 !h-5 shrink-0"><use href="#i-check"/></svg>
              <span>{{ session('avis_ok') }}</span>
            </div>
          @endif

          @if ($avisExcursion->isNotEmpty())
            <div class="grid gap-3.5 sm:grid-cols-2 mt-4">
              @foreach ($avisExcursion as $item)
                <article class="rcard">
                  <header>
                    <span class="ravatar" style="background:{{ $item->couleurAvatar() }}">{{ $item->initiales() }}</span>
                    <span><b>{{ $item->nom }}</b><small>{{ $item->ville ?: __('Voyageur') }}</small></span>
                    <span class="stars" aria-label="{{ __(':note sur 5', ['note' => $item->note]) }}">
                      @for ($i = 0; $i < 5; $i++)
                        <svg class="ic st {{ $i >= $item->note ? 'off' : '' }}"><use href="#i-star"/></svg>
                      @endfor
                    </span>
                  </header>
                  <p>« {{ $item->commentaire }} »</p>
                </article>
              @endforeach
            </div>
          @else
            <p class="text-[14px] text-faint mt-2">{{ __('Soyez le premier voyageur à noter cette sortie !') }}</p>
          @endif

          <form method="POST" action="{{ route('avis.store') }}" class="formcard mt-5 !p-5">
            @csrf
            <input type="hidden" name="excursion_id" value="{{ $excursion->id }}">
            <h3 class="font-serif text-[20px] mb-3">{{ __('Laisser votre note') }}</h3>
            <div class="field">
              <div class="star-picker" data-star-picker>
                <input type="hidden" name="note" value="{{ (int) old('note', 5) }}">
                @for ($n = 1; $n <= 5; $n++)
                  <button type="button" data-star-value="{{ $n }}" class="{{ $n <= (int) old('note', 5) ? 'lit' : '' }}" aria-label="{{ $n }} / 5">
                    <svg class="ic st"><use href="#i-star"/></svg>
                  </button>
                @endfor
              </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-x-3">
              <div class="field"><label for="show_avis_nom">{{ __('Votre nom') }} *</label><input id="show_avis_nom" name="nom" type="text" value="{{ old('nom') }}" placeholder="Awa Diop" required></div>
              <div class="field"><label for="show_avis_ville">{{ __('Ville') }} <span class="text-faint font-normal">({{ __('facultatif') }})</span></label><input id="show_avis_ville" name="ville" type="text" value="{{ old('ville') }}" placeholder="Dakar, Lyon…"></div>
            </div>
            <div class="field"><label for="show_avis_commentaire">{{ __('Votre avis') }} *</label><textarea id="show_avis_commentaire" name="commentaire" class="!h-[90px]" placeholder="{{ __('Comment s’est passée votre sortie ?') }}" required>{{ old('commentaire') }}</textarea></div>
            <button type="submit" class="btn btn-p btn-s"><svg class="ic"><use href="#i-send"/></svg>{{ __('Publier ma note') }}</button>
          </form>
        </section>
      </div>

      <aside class="reserve-aside hidden md:block">
        <div class="place-request-card">
          <span class="place-request-icon"><svg class="ic"><use href="#i-send"/></svg></span>
          <p class="eyebrow">{{ __('Envie de découvrir ce lieu ?') }}</p>
          <h2 class="font-serif text-[25px] leading-tight mt-1">{{ __('Parlons de votre sortie.') }}</h2>
          <p class="text-[13.5px] text-soft leading-relaxed mt-2.5">{{ __('Indiquez la date souhaitée, le nombre de voyageurs et votre point de départ. Idrisse vous confirme la disponibilité et le tarif sous 24 h.') }}</p>
          <a class="btn btn-clay w-full mt-5" href="{{ route('reservations.create', ['excursion' => $excursion->slug]) }}"><svg class="ic"><use href="#i-send"/></svg>{{ __('Faire une demande') }}</a>
          @if ($whatsapp)
            <a class="btn btn-wa w-full mt-2.5" href="https://wa.me/{{ $whatsapp }}?text={{ $messageWhatsApp }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>{{ __('Écrire sur WhatsApp') }}</a>
          @else
            <a class="btn btn-ghost w-full mt-2.5" href="{{ route('contact') }}">{{ __('Poser une question') }}</a>
          @endif
          <p class="place-request-note">{{ __('Votre demande ne vous engage à aucun paiement. Idrisse vous recontacte personnellement.') }}</p>
        </div>
      </aside>
    </div>

    @if ($similaires->isNotEmpty())
      <section class="mt-12 pt-10 border-t border-line">
        <div class="sec-head">
          <div><p class="eyebrow">{{ __('Continuer l’exploration') }}</p><h2 class="sec-title !text-[25px]">{{ __('D’autres idées de sortie') }}</h2></div>
          <a class="linkmore" href="{{ route('excursions.index') }}">{{ __('Tout voir') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
        </div>
        <div class="snap-rail -mx-4 px-4 md:mx-0 md:px-0 md:grid md:grid-cols-3 md:gap-5 md:overflow-visible">
          @foreach ($similaires as $index => $similaire)
            <div class="w-[84vw] max-w-[340px] md:w-auto md:max-w-none">
              @include('partials.excursions.card', ['excursion' => $similaire, 'index' => $index])
            </div>
          @endforeach
        </div>
      </section>
    @endif
  </div>
</main>

<!-- Barre d'action collante mobile -->
<div class="sticky-cta-bar md:hidden" aria-label="{{ __('Actions de réservation') }}">
  <div class="sticky-cta-info">
    <b>{{ $nomExcursion }}</b>
    <small>{{ $excursion->duree?->label() ?? __('Sur mesure') }} · {{ __('Sans paiement') }}</small>
  </div>
  <div class="flex items-center gap-2 shrink-0">
    @if ($whatsapp)
      <a class="btn btn-wa !w-[44px] !h-[44px] !p-0" href="https://wa.me/{{ $whatsapp }}?text={{ $messageWhatsApp }}" target="_blank" rel="noopener" aria-label="{{ __('Écrire à Idrisse sur WhatsApp') }}"><svg class="ic"><use href="#i-wa"/></svg></a>
    @endif
    <a class="btn btn-clay !h-[44px] !px-5" href="{{ route('reservations.create', ['excursion' => $excursion->slug]) }}">{{ __('Demander') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
  </div>
</div>
@endsection

@if (count($photosLightbox))
  @push('modals')
    @include('partials.lightbox', ['photosLightbox' => $photosLightbox])
  @endpush
@endif
