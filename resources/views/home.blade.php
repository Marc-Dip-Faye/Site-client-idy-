@extends('layouts.app')

@php
    $regions = $options['regions'];
    $whatsapp = preg_replace('/\D/', '', (string) ($agence['whatsapp'] ?? ''));
    $telephone = preg_replace('/\D/', '', (string) ($agence['telephone'] ?? $agence['whatsapp'] ?? ''));
    $telephoneAffiche = $agence['telephone'] ?? $agence['whatsapp'] ?? null;
    $emailAgence = $agence['email'] ?? null;
    $noteMoyenne = (float) $statistiques['note_moyenne'];
    $etoilesPleines = (int) round($noteMoyenne);
    $aDesRegions = count($regions) > 0;
    $hero = $regions[0] ?? [
        'valeur' => 'Sénégal',
        'total' => $options['total'],
        'accroche' => __('Excursions sur mesure avec Idrisse, du littoral au désert'),
        'scene' => 'scene-hero',
        'photo' => \App\Models\Excursion::optimiserUrlPhoto(config('teranga.regions.Dakar.photo'), 1200),
        'photo_medium' => \App\Models\Excursion::optimiserUrlPhoto(config('teranga.regions.Dakar.photo'), 640),
        'photo_alt' => __('Littoral sénégalais'),
    ];
    $galerieLightbox = ($galerie ?? collect())->map(fn (\App\Models\GaleriePhoto $p): array => [
        'url' => $p->photoPourLargeur(1440) ?? $p->photo,
        'alt' => __($p->texteAlternatif()),
        'legende' => trim(implode(' · ', array_filter([
            filled($p->titre) ? __($p->titre) : null,
            filled($p->lieu) ? __($p->lieu) : null,
            filled($p->legende) ? __($p->legende) : null,
        ]))),
    ])->values()->all();
@endphp

@section('page', 'home')
@section('title', __('Baobab Free Life Travel — Excursions au Sénégal avec Idrisse'))
@section('description', __('Bienvenue chez Baobab Free Life Travel. Idrisse, votre guide officiel, gère vos accueils et vous accompagne à la découverte de Gorée, du Lac Rose, du Saloum et du Sénégal.'))

@if (! empty($hero['photo']))
  @push('head')
    <link rel="preload" as="image" href="{{ $hero['photo_medium'] ?? $hero['photo'] }}" media="(max-width: 767px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ $hero['photo'] }}" media="(min-width: 768px)" fetchpriority="high">
  @endpush
@endif

@section('content')
<main id="main">

  <!-- ================= OUVERTURE APP / ÉDITORIALE ================= -->
  <section id="accueil" data-nav="accueil" class="pt-[68px] md:pt-[96px]">
    <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12 pt-3 md:pt-8">
      <div class="grid gap-5 lg:grid-cols-[1fr_auto] lg:items-end">
        <div class="stage" style="--sd:.04s">
          <p class="eyebrow"><span class="idy-live-dot"></span>Baobab Free Life Travel · {{ __('Dakar, Sénégal') }}</p>
          <h1 class="display mt-1.5 text-[clamp(34px,7vw,72px)] max-w-[14ch]">{{ __('Bonjour, moi c’est') }} <span class="idy-script">Idrisse.</span></h1>
          <p class="text-[14.5px] md:text-[18px] leading-relaxed text-soft mt-2.5 md:mt-3.5 max-w-[54ch]">{!! __('Avec <strong class="font-semibold text-ink">Baobab Free Life Travel</strong>, je vous accueille et vous emmène découvrir le Sénégal comme je l’aime : ses histoires, ses paysages et les belles rencontres en chemin.') !!}</p>
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 mt-4 md:mt-7">
            <a class="btn btn-clay !px-4 sm:!px-6" href="#explorer" data-scroll="explorer"><span>{{ __('Les sorties') }}</span><svg class="ic"><use href="#i-arrow"/></svg></a>
            @if ($whatsapp)
              <a class="btn btn-wa !px-4 sm:!px-6" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode(__('Bonjour Idrisse (Baobab Free Life Travel), je souhaite des informations sur vos excursions au Sénégal.')) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg><span>WhatsApp</span></a>
            @else
              <a class="btn btn-ghost !px-4 sm:!px-6" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg><span>{{ __('Parler à Idrisse') }}</span></a>
            @endif
          </div>
        </div>
        <div class="idy-personal-note hidden sm:flex reveal" style="--d:100ms">
          <span class="idy-note-mark">I</span>
          <span><b>{{ __('Idrisse · Guide officiel') }}</b><small>{{ __('Accueils & excursions — un seul interlocuteur, du premier message au retour.') }}</small></span>
        </div>
      </div>

      <!-- Visuel principal + sélecteur de destinations -->
      <div class="grid grid-cols-[minmax(0,1fr)] gap-3.5 lg:gap-5 {{ $aDesRegions ? 'lg:grid-cols-[minmax(0,1fr)_326px]' : '' }} mt-4 lg:mt-10 items-stretch">
        <figure class="hero-figure img-frame min-w-0" id="heroPhoto">
          <img
            id="heroImage"
            data-img
            src="{{ $hero['photo'] }}"
            srcset="{{ $hero['photo_medium'] ?? $hero['photo'] }} 640w, {{ $hero['photo'] }} 1200w"
            sizes="(max-width: 1023px) 94vw, {{ $aDesRegions ? '820px' : '1120px' }}"
            alt="{{ $hero['photo_alt'] }}"
            width="1200"
            height="750"
            fetchpriority="high"
            decoding="async">
          <svg class="scene img-fallback" aria-hidden="true"><use id="heroFallbackUse" href="#{{ $hero['scene'] ?? 'scene-goree' }}"/></svg>
          <span class="hero-badge-top" id="heroBadge">
            <svg class="ic !w-3.5 !h-3.5"><use href="#i-pin"/></svg>
            <span id="heroCountText">{{ $hero['total'] > 0 ? $hero['total'].' '.($hero['total'] > 1 ? __('excursions') : __('excursion')) : __('Sorties sur mesure') }}</span>
          </span>
          <figcaption class="hero-caption">
            <div>
              <h2 id="heroRegion">{{ $hero['valeur'] }}</h2>
              <p id="heroAccroche">{{ $hero['accroche'] }}</p>
            </div>
            @if ($aDesRegions)
              <a class="btn btn-white btn-s" id="heroLink" href="{{ route('excursions.index', ['region' => $hero['valeur']]) }}" data-region="{{ $hero['valeur'] }}">{{ __('Voir les sorties') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
            @else
              <a class="btn btn-white btn-s" href="{{ route('contact') }}">{{ __('Contacter Idrisse') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
            @endif
          </figcaption>
        </figure>

        <!-- Rail compact de pills destinations sur mobile -->
        @if (count($regions) > 0)
          <div class="lg:hidden min-w-0" id="destinationsMobile">
            <div class="snap-rail -mx-4 px-4" role="list" aria-label="{{ __('Choisir une région') }}">
              @foreach ($regions as $indexRegion => $region)
                <button type="button"
                  role="listitem"
                  class="dest-pill {{ $indexRegion === 0 ? 'active' : '' }}"
                  data-dest
                  data-dest-name="{{ $region['valeur'] }}"
                  data-dest-photo="{{ $region['photo'] }}"
                  data-dest-photo-medium="{{ $region['photo_medium'] ?? $region['photo'] }}"
                  data-dest-photo-thumb="{{ $region['photo_thumb'] ?? $region['photo'] }}"
                  data-dest-scene="{{ $region['scene'] ?? 'scene-hero' }}"
                  data-dest-alt="{{ $region['photo_alt'] }}"
                  data-dest-accroche="{{ $region['accroche'] }}"
                  data-dest-total="{{ $region['total'] }}"
                  data-dest-url="{{ route('excursions.index', ['region' => $region['valeur']]) }}"
                  aria-pressed="{{ $indexRegion === 0 ? 'true' : 'false' }}">
                  <span class="dest-pill-img img-frame">
                    <img data-img src="{{ $region['photo_thumb'] ?? $region['photo'] }}" alt="" width="68" height="68" loading="lazy" decoding="async">
                  </span>
                  <span>{{ $region['valeur'] }}</span>
                  <em>{{ $region['total'] }}</em>
                </button>
              @endforeach
            </div>
          </div>
        @endif

        @if ($aDesRegions)
          <div class="hidden lg:flex lg:flex-col lg:justify-between lg:pl-1" id="destinations">
            <div>
              <p class="eyebrow">{{ __('Choisir une région') }}</p>
              <ul class="dest-list" id="destList">
                @foreach ($regions as $indexRegion => $region)
                  <li>
                    <button type="button"
                      class="dest-item {{ $indexRegion === 0 ? 'active' : '' }}"
                      data-dest
                      data-dest-name="{{ $region['valeur'] }}"
                      data-dest-photo="{{ $region['photo'] }}"
                      data-dest-photo-medium="{{ $region['photo_medium'] ?? $region['photo'] }}"
                      data-dest-photo-thumb="{{ $region['photo_thumb'] ?? $region['photo'] }}"
                      data-dest-scene="{{ $region['scene'] ?? 'scene-hero' }}"
                      data-dest-alt="{{ $region['photo_alt'] }}"
                      data-dest-accroche="{{ $region['accroche'] }}"
                      data-dest-total="{{ $region['total'] }}"
                      data-dest-url="{{ route('excursions.index', ['region' => $region['valeur']]) }}"
                      aria-pressed="{{ $indexRegion === 0 ? 'true' : 'false' }}">
                      <span class="dest-thumb img-frame">
                        <img data-img src="{{ $region['photo_thumb'] ?? $region['photo'] }}" alt="" width="104" height="88" loading="lazy" decoding="async">
                      </span>
                      <span>
                        <b>{{ $region['valeur'] }}</b>
                        <small>{{ $region['accroche'] }}</small>
                      </span>
                      <span class="flex items-center gap-1.5 text-[12px] num text-faint">{{ $region['total'] }}<svg class="ic"><use href="#i-arrow"/></svg></span>
                    </button>
                  </li>
                @endforeach
              </ul>
            </div>
            <p class="text-[12px] leading-relaxed text-faint mt-3">{{ __('Touchez une destination pour apercevoir ses paysages et filtrer les sorties.') }}</p>
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- ================= CATALOGUE ================= -->
  <section id="explorer" data-nav="explorer" class="pt-12 md:pt-20 pb-4">
    <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
      <div class="sec-head reveal">
        <div>
          <p class="eyebrow">{{ __('Catalogue') }}</p>
          <h2 class="sec-title">{{ __('Où est-ce qu’on part ?') }}</h2>
          <p class="sec-sub">{{ __('Choisissez une idée de sortie ou filtrez selon votre envie du moment.') }}</p>
        </div>
        <a class="linkmore" href="{{ route('excursions.index') }}">{{ __('Tout explorer') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
      </div>

      <form class="reveal" id="filtresForm" method="GET" action="{{ route('home') }}" role="search">
        <div class="grid gap-2.5 md:grid-cols-[minmax(0,1fr)_200px_210px] items-center">
          <label class="searchbox" aria-label="{{ __('Rechercher une excursion') }}">
            <svg class="ic"><use href="#i-search"/></svg>
            <input type="search" id="searchInput" name="q" value="{{ $filtres->q }}" placeholder="{{ __('Gorée, safari, désert, Dakar…') }}" autocomplete="off">
            <button type="button" id="searchClear" class="search-clear {{ filled($filtres->q) ? '' : 'hidden' }}" aria-label="{{ __('Effacer la recherche') }}"><svg class="ic"><use href="#i-x"/></svg></button>
          </label>
          <div class="grid grid-cols-2 md:contents gap-2.5">
            <div class="sortbox">
              <select id="dureeSelect" name="duree" aria-label="{{ __('Filtrer par durée') }}">
                <option value="">{{ __('Toutes durées') }}</option>
                @foreach ($options['durees'] as $duree)
                  <option value="{{ $duree['valeur'] }}" @selected($filtres->duree?->value === $duree['valeur'])>{{ $duree['libelle'] }}</option>
                @endforeach
              </select>
            </div>
            <div class="sortbox">
              <select id="sortSelect" name="tri" aria-label="{{ __('Trier les excursions') }}">
                @foreach ($options['tris'] as $valeurTri => $libelleTri)
                  <option value="{{ $valeurTri }}" @selected($filtres->tri->value === $valeurTri)>{{ $libelleTri }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>

        <noscript>
          <div class="mt-3"><button class="btn btn-p btn-s" type="submit">{{ __('Filtrer les sorties') }}</button></div>
        </noscript>

        <div class="chiprow flex flex-nowrap overflow-x-auto items-center gap-2 mt-3 -mx-4 px-4 pb-1 md:flex-wrap md:overflow-visible md:mx-0 md:px-0" id="chipRow">
          <a class="chip {{ $filtres->aDesFiltres() ? '' : 'active' }}" href="{{ route('home') }}#explorer" data-categorie="">{{ __('Toutes') }}</a>
          @foreach ($options['categories'] as $categorie)
            <a class="chip {{ $filtres->categorie?->value === $categorie['valeur'] ? 'active' : '' }}" href="{{ route('home', ['categorie' => $categorie['valeur']]) }}#explorer" data-categorie="{{ $categorie['valeur'] }}">{{ $categorie['nom_court'] }}</a>
          @endforeach
          <span class="w-px h-5 bg-line2 shrink-0 mx-1 hidden md:block" aria-hidden="true"></span>
          <button class="chip chip-fav {{ $filtres->favoris !== null ? 'active' : '' }}" data-favoris="1" type="button"><svg class="ic"><use href="#i-heart"/></svg>{{ __('Favoris') }} <span id="favCount">0</span></button>
        </div>

        <input type="hidden" id="filtreCategorie" name="categorie" value="{{ $filtres->categorie?->value }}">
        <input type="hidden" id="filtreRegion" name="region" value="{{ $filtres->region }}">
        <input type="hidden" id="filtreFavoris" value="{{ $filtres->favoris !== null ? '1' : '0' }}">
      </form>

      <p id="annonceResultats" class="sr-only" role="status" aria-live="polite"></p>
      @include('partials.excursions.results')
    </div>
  </section>

  <!-- ================= COMMENT ÇA SE PASSE ================= -->
  <section id="pourquoi" data-nav="explorer" class="pt-12 md:pt-20">
    <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
      <div class="sec-head reveal">
        <div>
          <p class="eyebrow">{{ __('Simple et direct') }}</p>
          <h2 class="sec-title">{{ __('Une sortie fluide, du début à la fin') }}</h2>
          <p class="sec-sub">{{ __('Aucun paiement en ligne imposé : vous échangez d’abord directement avec Idrisse.') }}</p>
        </div>
        <a class="linkmore" href="{{ route('organisation') }}">{{ __('Rencontrer Idrisse') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
      </div>

      <div class="grid gap-3.5 md:grid-cols-3">
        <article class="step-card reveal" style="--d:0ms">
          <span class="step-num">1</span>
          <h3>{{ __('Choisissez votre sortie') }}</h3>
          <p>{{ __('Parcourez les lieux qui vous inspirent et gardez vos préférés dans vos favoris.') }}</p>
        </article>
        <article class="step-card reveal" style="--d:70ms">
          <span class="step-num">2</span>
          <h3>{{ __('Échangez avec Idrisse') }}</h3>
          <p>{{ __('Envoyez votre date et le nombre de voyageurs : Idrisse confirme la disponibilité et le tarif sous 24 h.') }}</p>
        </article>
        <article class="step-card reveal" style="--d:140ms">
          <span class="step-num">3</span>
          <h3>{{ __('Profitez à votre rythme') }}</h3>
          <p>{{ __('Rendez-vous sur place en petit groupe ou en format privé, guidé par un passionné du Sénégal.') }}</p>
        </article>
      </div>

      <div class="reveal flex items-center gap-2 flex-wrap mt-6 text-[11.5px] text-faint">
        <span class="mr-1 font-medium">{{ __('Paiements acceptés sur confirmation :') }}</span>
        @foreach ($agence['paiements'] ?? ['Wave', 'Orange Money', 'Free Money', 'Visa', 'Mastercard'] as $paiement)
          <span class="paypill">{{ $paiement }}</span>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ================= GALERIE DES ACTIVITÉS ================= -->
  @if (isset($galerie) && $galerie->isNotEmpty())
    <section id="galerie" class="pt-12 md:pt-20">
      <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
        <div class="sec-head reveal">
          <div>
            <p class="eyebrow">{{ __('Galerie') }} · {{ $totalGalerie ?? $galerie->count() }} {{ __('photos') }}</p>
            <h2 class="sec-title">{{ __('Nos activités en images') }}</h2>
            <p class="sec-sub">{{ __('Quelques instants pris au fil des sorties : pirogues, dunes, marchés et rencontres.') }}</p>
          </div>
          <a class="linkmore" href="{{ route('galerie') }}">{{ __('Voir toute la galerie') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
        </div>

        <div class="galerie-masonry-home reveal">
          @foreach ($galerie as $index => $photo)
            @php
              $dim = $photo->dimensions();
              $w = $dim['width'] ?? 800;
              $h = $dim['height'] ?? 600;
            @endphp
            <figure
              class="galerie-card img-frame"
              style="aspect-ratio: {{ $photo->ratioCss() }}"
              data-lightbox-open="{{ $index }}">
              <img
                data-img
                src="{{ $photo->photoPourLargeur(960) }}"
                alt="{{ __($photo->texteAlternatif()) }}"
                width="{{ $w }}"
                height="{{ $h }}"
                loading="lazy"
                decoding="async">
              <span class="galerie-zoom" aria-hidden="true"><svg class="ic !w-3.5 !h-3.5"><use href="#i-search"/></svg></span>
              <figcaption class="galerie-caption">
                @if ($photo->lieu)
                  <span class="galerie-lieu"><svg class="ic !w-3 !h-3"><use href="#i-pin"/></svg>{{ __($photo->lieu) }}</span>
                @endif
                <b>{{ __($photo->titre) }}</b>
              </figcaption>
            </figure>
          @endforeach
        </div>

        <div class="mt-5 text-center sm:hidden">
          <a href="{{ route('galerie') }}" class="btn btn-ghost btn-s w-full"><svg class="ic"><use href="#i-photo"/></svg>{{ __('Voir toute la galerie') }} ({{ $totalGalerie ?? $galerie->count() }})</a>
        </div>
      </div>
    </section>
  @endif

  <!-- ================= AVIS ================= -->
  <section id="avis" data-nav="avis" class="pt-12 md:pt-20">
    <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
      <div class="sec-head reveal">
        <div>
          <p class="eyebrow">{{ __('Retours voyageurs') }}</p>
          <h2 class="sec-title">{{ __('Ils ont voyagé avec Idrisse') }}</h2>
          <p class="sec-sub">{{ __('Des journées vécues sur place, racontées par nos voyageurs.') }}</p>
        </div>
        <a class="linkmore" href="{{ route('avis') }}">{{ __('Tous les avis') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
      </div>
      <div class="grid grid-cols-[minmax(0,1fr)] gap-6 lg:grid-cols-[310px_minmax(0,1fr)] lg:gap-8 items-start">
        <div class="rate-card reveal min-w-0">
          <div class="flex items-end justify-between gap-4">
            <div>
              <div class="rate-big">{{ number_format($noteMoyenne, 1, ',', ' ') }}</div>
              <div class="stars" aria-label="{{ __(':note étoiles sur 5', ['note' => number_format($noteMoyenne, 1, ',', ' ')]) }}">
                @for ($i = 0; $i < 5; $i++)
                  <svg class="ic st {{ $i >= $etoilesPleines ? 'off' : '' }}"><use href="#i-star"/></svg>
                @endfor
              </div>
            </div>
            <p class="!mb-1 text-right">{{ __(':count avis cumulés', ['count' => number_format($statistiques['avis'], 0, ',', ' ')]) }}</p>
          </div>
          <div class="mt-4">
            @foreach ($statistiques['categories'] as $categorieNote)
              <div class="bar"><span>{{ $categorieNote['nom_court'] }}</span><span class="track"><i style="--w:{{ $categorieNote['largeur'] }}%"></i></span><span class="num">{{ number_format($categorieNote['note'], 1, ',', ' ') }}</span></div>
            @endforeach
          </div>
          <a class="btn btn-ghost btn-s w-full mt-5" href="{{ route('avis') }}#laisser-avis"><svg class="ic"><use href="#i-star"/></svg>{{ __('Laisser une note') }}</a>
        </div>

        <div class="reveal min-w-0">
          <div class="snap-rail -mx-4 px-4 md:mx-0 md:px-0 md:grid md:grid-cols-2 xl:grid-cols-3 md:gap-4 md:overflow-visible">
            @foreach ($avis as $retour)
              <article class="rcard w-[84vw] max-w-[330px] md:w-auto md:max-w-none">
                <header>
                  <span class="ravatar" style="background:{{ $retour['couleur'] ?? '#1F5C60' }}">{{ collect(explode(' ', $retour['nom']))->map(fn (string $mot): string => mb_substr($mot, 0, 1))->take(2)->implode('') }}</span>
                  <span><b>{{ $retour['nom'] }}</b><small>{{ $retour['ville'] }}</small></span>
                  <span class="stars" aria-label="{{ __(':note sur 5', ['note' => $retour['note']]) }}">
                    @for ($i = 0; $i < 5; $i++)
                      <svg class="ic st {{ $i >= $retour['note'] ? 'off' : '' }}"><use href="#i-star"/></svg>
                    @endfor
                  </span>
                </header>
                <p>« {{ $retour['texte'] }} »</p>
                <span class="rtag">{{ __($retour['lieu']) }}</span>
              </article>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= APPEL ================= -->
  <section id="cta" data-nav="avis" class="pt-12 md:pt-20">
    <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
      <div class="cta-band reveal flex flex-col md:flex-row md:items-end md:justify-between gap-6">
        <div>
          <h2>{{ __('On prépare votre sortie ?') }}</h2>
          <p>{{ __('Dites à Idrisse quand vous souhaitez partir et ce qui vous ferait plaisir. Il vous répond personnellement sous 24 h ouvrées.') }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
          <a class="btn btn-white" id="ctaBookBtn" href="{{ route('reservations.create') }}"><svg class="ic"><use href="#i-send"/></svg>{{ __('Faire une demande') }}</a>
          @if ($whatsapp)
            <a class="btn" style="border:1px solid rgba(251,249,245,.34);color:#FBF9F5" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode(__('Bonjour Idrisse (Baobab Free Life Travel), je souhaite préparer une excursion au Sénégal.')) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>{{ __('Contacter via WhatsApp') }}</a>
          @else
            <a class="btn" style="border:1px solid rgba(251,249,245,.34);color:#FBF9F5" href="{{ route('contact') }}">{{ __('Poser une question') }}</a>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CONTACT ================= -->
  <section id="contact" data-nav="contact" class="pt-12 md:pt-20 pb-14 md:pb-20">
    <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
      <div class="grid gap-8 lg:grid-cols-[1fr_1.1fr] lg:gap-14 items-start">
        <div class="reveal">
          <p class="eyebrow">{{ __('Contact direct') }}</p>
          <h2 class="sec-title">{{ __('Un mot à Idrisse ?') }}</h2>
          <p class="sec-sub">{{ __('Une question, une envie de sortie ou un programme sur mesure ? Écrivez directement à votre guide officiel.') }}</p>
          <div class="flex flex-col gap-3 mt-6">
            @if ($whatsapp)
              <a class="citem citem-wa" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode(__('Bonjour Idrisse (Baobab Free Life Travel), je souhaite des informations sur vos excursions au Sénégal.')) }}" target="_blank" rel="noopener"><span class="tile"><svg class="ic"><use href="#i-wa"/></svg></span><span><small>{{ __('Contacter via WhatsApp') }}</small><b>{{ $agence['whatsapp'] }}</b></span></a>
            @endif
            @if ($telephone)
              <a class="citem" href="tel:+{{ $telephone }}"><span class="tile"><svg class="ic"><use href="#i-phone"/></svg></span><span><small>{{ __('Téléphone') }}</small><b>{{ $telephoneAffiche }}</b></span></a>
            @endif
            @if (filled($emailAgence))
              <a class="citem" href="mailto:{{ $emailAgence }}"><span class="tile"><svg class="ic"><use href="#i-mail"/></svg></span><span><small>{{ __('Email') }}</small><b>{{ $emailAgence }}</b></span></a>
            @endif
            <div class="citem"><span class="tile"><svg class="ic"><use href="#i-clock"/></svg></span><span><small>{{ __('Horaires') }}</small><b>{{ $agence['horaires'] ?? __('Lundi – samedi, 8h30 à 19h00 (GMT)') }}</b></span></div>
          </div>
        </div>

        @if ($whatsapp || filled($emailAgence))
          <form class="formcard reveal" id="contactForm" data-whatsapp="{{ $whatsapp }}" data-email="{{ $emailAgence ?? '' }}" style="--d:80ms" novalidate>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
              <div class="field" id="fName"><label for="cName">{{ __('Nom complet') }}</label><input id="cName" data-contact-name type="text" placeholder="Awa Diop" autocomplete="name"><small class="err">{{ __('Indiquez votre nom.') }}</small></div>
              <div class="field" id="fEmail"><label for="cEmail">{{ __('Email') }}</label><input id="cEmail" data-contact-email data-required type="email" placeholder="{{ __('vous@exemple.com') }}" autocomplete="email"><small class="err">{{ __('Adresse email invalide.') }}</small></div>
            </div>
            <div class="field"><label for="cSubject">{{ __('Sujet') }}</label>
              <select id="cSubject" data-contact-subject>
                <option>{{ __('Réservation d’une excursion') }}</option>
                <option>{{ __('Excursion privée ou sur mesure') }}</option>
                <option>{{ __('Groupe ou entreprise') }}</option>
                <option>{{ __('Partenariat') }}</option>
                <option>{{ __('Autre question') }}</option>
              </select>
            </div>
            <div class="field" id="fMsg"><label for="cMsg">{{ __('Message') }}</label><textarea id="cMsg" data-contact-message placeholder="{{ __('Dates envisagées, nombre de voyageurs, demandes particulières…') }}"></textarea><small class="err">{{ __('Votre message doit contenir au moins 10 caractères.') }}</small></div>
            <button class="btn btn-p w-full" type="submit" id="cSubmit"><svg class="ic"><use href="{{ $whatsapp ? '#i-wa' : '#i-send' }}"/></svg>{{ $whatsapp ? __('Écrire à Idrisse sur WhatsApp') : __('Envoyer le message') }}</button>
            <p class="formnote"><svg class="ic"><use href="#i-shield"/></svg>{{ __('Réponse sous 24 h ouvrées. Vos données ne sont pas transmises à des tiers.') }}</p>
          </form>
        @else
          <div class="formcard reveal" style="--d:80ms">
            <div class="empty !border-0 !p-4">
              <svg class="ic"><use href="#i-send"/></svg>
              <h3>{{ __('Préparer une demande de sortie') }}</h3>
              <p>{{ __('Indiquez la sortie qui vous intéresse, vos dates et le nombre de voyageurs. Idrisse vous recontacte sous 24 h ouvrées.') }}</p>
              <a class="btn btn-clay" href="{{ route('reservations.create') }}"><svg class="ic"><use href="#i-send"/></svg>{{ __('Faire une demande') }}</a>
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>
</main>
@endsection

@push('modals')
  @include('partials.lightbox', ['photosLightbox' => $galerieLightbox])
@endpush
