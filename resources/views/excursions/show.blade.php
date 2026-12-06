@extends('layouts.app')

@php
    $whatsapp = preg_replace('/\D/', '', (string) config('teranga.agence.whatsapp'));
    $messageWhatsApp = rawurlencode('Bonjour, je souhaite des informations sur l’excursion '.$excursion->nom.'.');
    $paragraphes = array_values(array_filter(preg_split('/\R{2,}/', trim((string) $excursion->description))));
    $galerie = $excursion->galeriePhotos();
    $photos = array_merge(
        $excursion->photo ? [['url' => $excursion->photo, 'alt' => $excursion->texteAlternatifPhoto(), 'legende' => null]] : [],
        $galerie
    );
    $photosHero = array_slice($photos, 0, 3);
    $photosGalerie = array_slice($photos, 3);
@endphp

@section('page', 'excursion')
@section('title', $excursion->nom.' avec Idy — Guide au Sénégal')
@section('description', $excursion->resume)

@section('content')
<main id="main" class="pt-[64px] md:pt-[76px] pb-16">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <nav class="crumb pt-6" aria-label="Fil d’Ariane">
      <a href="{{ route('home') }}">Accueil</a>
      <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      <a href="{{ route('excursions.index') }}">Excursions</a>
      <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      <span aria-current="page">{{ $excursion->nom }}</span>
    </nav>

    <header class="place-heading mt-6 md:mt-8">
      <div class="place-heading-copy">
        <p class="place-eyebrow">{{ $excursion->categorie?->nomCourt() ?? 'Excursion' }} <span>·</span> {{ $excursion->region }}</p>
        <h1 class="display">{{ $excursion->nom }}</h1>
        <p class="place-summary">{{ $excursion->resume }}</p>
        <p class="place-location"><svg class="ic"><use href="#i-pin"/></svg>{{ $excursion->localisation ?: $excursion->region }}</p>
      </div>
      <a class="btn btn-p place-heading-cta" href="{{ route('reservations.create', ['excursion' => $excursion->slug]) }}"><svg class="ic"><use href="#i-send"/></svg>Faire une demande</a>
    </header>

    @if (count($photosHero))
      <section class="place-hero-gallery mt-6 md:mt-8" aria-label="Photos de {{ $excursion->nom }}">
        @foreach ($photosHero as $index => $photo)
          <figure class="place-photo place-photo-{{ $index + 1 }}">
            <img src="{{ $index === 0 ? $excursion->photoPourLargeur(900) : $photo['url'] }}" @if ($index === 0) srcset="{{ $excursion->photoPourLargeur(640) }} 640w, {{ $excursion->photoPourLargeur(1000) }} 1000w, {{ $excursion->photoPourLargeur(1440) }} 1440w" sizes="(max-width: 767px) 100vw, (max-width: 1199px) 68vw, 850px" @endif alt="{{ $photo['alt'] }}" width="1200" height="800" @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async">
            @if (filled($photo['legende']))<figcaption>{{ $photo['legende'] }}</figcaption>@endif
          </figure>
        @endforeach
        @if (count($photos) > 3)
          <a class="place-photo-count" href="#galerie" aria-label="Voir toutes les photos">{{ count($photos) }} photos <svg class="ic"><use href="#i-arrow"/></svg></a>
        @endif
      </section>
    @else
      <div class="place-photo-fallback mt-6 md:mt-8" role="img" aria-label="Illustration de {{ $excursion->nom }}"><svg class="scene"><use href="#{{ $excursion->scene_symbol }}"/></svg></div>
    @endif

    <div class="place-layout mt-8 md:mt-10">
      <div class="place-content">
        <section class="place-section" aria-labelledby="about-title">
          <p class="place-eyebrow">Une découverte avec Idy</p>
          <h2 class="font-serif text-[26px] md:text-[32px] leading-tight" id="about-title">{{ $excursion->nom }}, à votre rythme</h2>
          <div class="place-description mt-4">
            @forelse ($paragraphes as $paragraphe)
              <p>{{ $paragraphe }}</p>
            @empty
              <p>{{ $excursion->resume }}</p>
            @endforelse
          </div>
        </section>

        @if (count($photosGalerie))
          <section class="place-section" id="galerie" aria-labelledby="gallery-title">
            <div class="place-section-heading">
              <div><p class="place-eyebrow">En images</p><h2 class="font-serif text-[25px] md:text-[29px]" id="gallery-title">Quelques instants sur place</h2></div>
              <span class="place-photo-total">{{ count($photos) }} photos</span>
            </div>
            <div class="gallery-grid place-gallery-grid">
              @foreach ($photosGalerie as $photo)
                <figure>
                  <img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" width="900" height="675" loading="lazy" decoding="async">
                  @if (filled($photo['legende']))<figcaption>{{ $photo['legende'] }}</figcaption>@endif
                </figure>
              @endforeach
            </div>
          </section>
        @endif

        <section class="place-section" aria-labelledby="practical-title">
          <p class="place-eyebrow">Pour préparer votre sortie</p>
          <h2 class="font-serif text-[25px] md:text-[29px]" id="practical-title">Informations pratiques</h2>
          <div class="place-facts">
            <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-clock"/></svg></span><span><b>{{ $excursion->duree?->label() ?? 'Durée à convenir' }}</b><small>Le rythme et les détails se précisent avec Idy.</small></span></div>
            <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-pin"/></svg></span><span><b>{{ $excursion->localisation ?: $excursion->region }}</b><small>Le lieu de départ est à définir avec vous.</small></span></div>
            @if (filled($excursion->horaire_depart))
              <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-cal"/></svg></span><span><b>Horaire indicatif : {{ $excursion->horaire_depart }}</b><small>À confirmer selon votre date et votre point de départ.</small></span></div>
            @endif
            @if ($excursion->groupe_max)
              <div class="factcard"><span class="tile"><svg class="ic"><use href="#i-users"/></svg></span><span><b>Jusqu’à {{ $excursion->groupe_max }} voyageurs</b><small>Une sortie à taille humaine, accompagnée par Idy.</small></span></div>
            @endif
          </div>
          @if (! empty($excursion->inclus))
            <div class="place-inclusions mt-6">
              <h3 class="font-serif text-[20px] mb-3">Ce qui est prévu</h3>
              <div class="flex flex-wrap gap-2">
                @foreach ($excursion->inclus as $element)
                  <span class="incl"><svg class="ic"><use href="#i-check"/></svg>{{ $element }}</span>
                @endforeach
              </div>
            </div>
          @endif
        </section>
      </div>

      <aside class="reserve-aside">
        <div class="place-request-card">
          <span class="place-request-icon"><svg class="ic"><use href="#i-send"/></svg></span>
          <p class="place-eyebrow">Une question ou une envie ?</p>
          <h2 class="font-serif text-[25px] leading-tight mt-2">Parlons de votre sortie.</h2>
          <p class="text-[13px] text-soft leading-relaxed mt-3">Envoyez votre demande à Idy. Vous pourrez préciser la date, le nombre de voyageurs et le lieu de départ souhaité.</p>
          <a class="btn btn-p w-full mt-5" href="{{ route('reservations.create', ['excursion' => $excursion->slug]) }}"><svg class="ic"><use href="#i-send"/></svg>Faire une demande</a>
          @if ($whatsapp)
            <a class="btn btn-ghost w-full mt-2" href="https://wa.me/{{ $whatsapp }}?text={{ $messageWhatsApp }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Écrire à Idy sur WhatsApp</a>
          @else
            <a class="btn btn-ghost w-full mt-2" href="{{ route('contact') }}">Contacter Idy</a>
          @endif
          <p class="place-request-note">Votre demande ne vous engage pas. Idy vous recontacte pour confirmer les détails.</p>
        </div>
      </aside>
    </div>

    @if ($similaires->isNotEmpty())
      <section class="mt-14 pt-10 border-t border-line">
        <div class="sec-head"><h2 class="sec-title !text-[26px]">D’autres idées de sortie</h2><a class="linkmore" href="{{ route('excursions.index') }}">Toutes les excursions<svg class="ic"><use href="#i-arrow"/></svg></a></div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($similaires as $index => $similaire)
            @include('partials.excursions.card', ['excursion' => $similaire, 'index' => $index])
          @endforeach
        </div>
      </section>
    @endif
  </div>
</main>
@endsection
