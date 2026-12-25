@extends('layouts.app')

@php
    $photosLightbox = $photos->map(fn (\App\Models\GaleriePhoto $p): array => [
        'url' => $p->photoPourLargeur(1440) ?? $p->photo,
        'alt' => $p->texteAlternatif(),
        'legende' => trim(implode(' · ', array_filter([$p->titre, $p->lieu, $p->legende]))),
    ])->values()->all();
@endphp

@section('page', 'galerie')
@section('title', 'Galerie photos — Les activités d’Idy au Sénégal')
@section('description', 'Découvrez en images les excursions, paysages et moments de partage avec Idy au Sénégal.')

@section('content')
<main id="main" class="pt-[74px] md:pt-[108px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <header class="mb-5 md:mb-9 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
      <div class="max-w-2xl">
        <p class="eyebrow">Galerie · {{ $totalPhotos }} photo{{ $totalPhotos > 1 ? 's' : '' }}</p>
        <h1 class="display text-[clamp(30px,5.5vw,56px)]">Les sorties en images.</h1>
        <p class="sec-sub">Moments sur place, paysages et rencontres vécues lors des excursions avec Idy. Touchez une photo pour l’ouvrir en plein écran.</p>
      </div>
      <a href="{{ route('reservations.create') }}" class="btn btn-clay btn-s self-start md:self-auto"><svg class="ic"><use href="#i-send"/></svg>Préparer ma sortie</a>
    </header>

    @if ($categoriesComptees->isNotEmpty())
      <div class="chiprow flex flex-nowrap overflow-x-auto items-center gap-2 -mx-4 px-4 pb-2 mb-5 md:flex-wrap md:overflow-visible md:mx-0 md:px-0" aria-label="Filtrer la galerie par thème">
        <a href="{{ route('galerie') }}" class="chip {{ $categorieActive === '' ? 'active' : '' }}">Toutes <span class="text-[11px] opacity-65 num">{{ $totalPhotos }}</span></a>
        @foreach ($categoriesComptees as $cat => $nb)
          <a href="{{ route('galerie', ['categorie' => $cat]) }}" class="chip {{ $categorieActive === $cat ? 'active' : '' }}">{{ $categoriesLabels[$cat] ?? $cat }} <span class="text-[11px] opacity-65 num">{{ $nb }}</span></a>
        @endforeach
      </div>
    @endif

    @if ($photos->isNotEmpty())
      <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">
        @foreach ($photos as $index => $photo)
          <figure class="galerie-card img-frame {{ $index === 0 ? 'col-span-2 md:col-span-2 aspect-[16/10]' : 'aspect-[4/3]' }}" data-lightbox-open="{{ $index }}">
            <img
              data-img
              src="{{ $photo->photoPourLargeur($index === 0 ? 960 : 640) }}"
              srcset="{{ $photo->photoPourLargeur(480) }} 480w, {{ $photo->photoPourLargeur(960) }} 960w"
              sizes="{{ $index === 0 ? '(max-width: 767px) 94vw, 64vw' : '(max-width: 767px) 46vw, 31vw' }}"
              alt="{{ $photo->texteAlternatif() }}"
              width="800"
              height="600"
              @if ($index < 3) fetchpriority="high" @else loading="lazy" @endif
              decoding="async">
            <figcaption class="galerie-caption">
              @if ($photo->lieu)
                <span class="galerie-lieu"><svg class="ic !w-3 !h-3"><use href="#i-pin"/></svg>{{ $photo->lieu }}</span>
              @endif
              <b>{{ $photo->titre }}</b>
              @if ($photo->legende)
                <small class="hidden sm:block">{{ $photo->legende }}</small>
              @endif
            </figcaption>
          </figure>
        @endforeach
      </div>
    @else
      <div class="empty">
        <svg class="ic"><use href="#i-photo"/></svg>
        <h3>Aucune photo dans cette catégorie</h3>
        <p>Découvrez toutes les photos des activités d’Idy ou explorez nos excursions.</p>
        <div class="flex flex-wrap justify-center gap-2.5">
          @if ($categorieActive !== '')
            <a href="{{ route('galerie') }}" class="btn btn-p btn-s">Toutes les photos</a>
          @endif
          <a href="{{ route('excursions.index') }}" class="btn btn-ghost btn-s">Voir les excursions</a>
        </div>
      </div>
    @endif

    <div class="cta-band mt-12 flex flex-col md:flex-row md:items-end md:justify-between gap-5">
      <div>
        <h2>Envie de vivre ces moments sur place ?</h2>
        <p>Choisissez une sortie ou envoyez vos envies à Idy : il prépare votre journée à votre rythme.</p>
      </div>
      <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('excursions.index') }}" class="btn btn-white">Explorer les sorties <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a href="{{ route('reservations.create') }}" class="btn" style="border:1px solid rgba(251,249,245,.34);color:#FBF9F5">Faire une demande</a>
      </div>
    </div>
  </div>
</main>
@endsection

@push('modals')
  @include('partials.lightbox', ['photosLightbox' => $photosLightbox])
@endpush
