@extends('layouts.app')

@php
    $photosLightbox = $photos->map(fn (\App\Models\GaleriePhoto $p): array => [
        'url' => $p->photoPourLargeur(1440) ?? $p->photo,
        'alt' => __($p->texteAlternatif()),
        'legende' => trim(implode(' · ', array_filter([
            filled($p->titre) ? __($p->titre) : null,
            filled($p->lieu) ? __($p->lieu) : null,
            filled($p->legende) ? __($p->legende) : null,
        ]))),
    ])->values()->all();
@endphp

@section('page', 'galerie')
@section('title', __('Galerie photos — Baobab Free Life Travel'))
@section('description', __('Découvrez en images les excursions, paysages et moments de partage au Sénégal avec Baobab Free Life Travel et Idrisse.'))

@section('content')
<main id="main" class="pt-[74px] md:pt-[108px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <header class="mb-6 md:mb-10 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
      <div class="max-w-2xl">
        <p class="eyebrow">{{ __('Galerie') }} · {{ $totalPhotos }} {{ $totalPhotos > 1 ? __('photos') : __('photo') }}</p>
        <h1 class="display text-[clamp(30px,5.5vw,56px)]">{{ __('Les sorties en images.') }}</h1>
        <p class="sec-sub">{{ __('Moments réels, paysages et rencontres vécues sur le terrain avec Idrisse. Touchez une photo pour l’ouvrir en plein écran.') }}</p>
      </div>
      <a href="{{ route('reservations.create') }}" class="btn btn-clay btn-s self-start md:self-auto"><svg class="ic"><use href="#i-send"/></svg>{{ __('Préparer ma sortie') }}</a>
    </header>

    @if ($categoriesComptees->isNotEmpty())
      <div class="chiprow flex flex-nowrap overflow-x-auto items-center gap-2 -mx-4 px-4 pb-2 mb-6 md:flex-wrap md:overflow-visible md:mx-0 md:px-0" aria-label="{{ __('Filtrer la galerie par thème') }}">
        <a href="{{ route('galerie') }}" class="chip {{ $categorieActive === '' ? 'active' : '' }}">{{ __('Toutes') }} <span class="text-[11px] opacity-65 num">{{ $totalPhotos }}</span></a>
        @foreach ($categoriesComptees as $cat => $nb)
          <a href="{{ route('galerie', ['categorie' => $cat]) }}" class="chip {{ $categorieActive === $cat ? 'active' : '' }}">{{ $categoriesLabels[$cat] ?? __($cat) }} <span class="text-[11px] opacity-65 num">{{ $nb }}</span></a>
        @endforeach
      </div>
    @endif

    @if ($photos->isNotEmpty())
      <div class="galerie-masonry">
        @foreach ($photos as $index => $photo)
          @php
            $dim = $photo->dimensions();
            $estPano = $photo->orientation() === 'panoramique' && $photos->count() > 2;
            $w = $dim['width'] ?? 800;
            $h = $dim['height'] ?? 600;
          @endphp
          <figure
            class="galerie-card img-frame {{ $estPano ? 'galerie-card-pano' : '' }}"
            style="aspect-ratio: {{ $photo->ratioCss() }}"
            data-lightbox-open="{{ $index }}">
            <img
              data-img
              src="{{ $photo->photoPourLargeur($estPano ? 1400 : 960) }}"
              alt="{{ __($photo->texteAlternatif()) }}"
              width="{{ $w }}"
              height="{{ $h }}"
              @if ($index < 3) fetchpriority="high" @else loading="lazy" @endif
              decoding="async">
            <span class="galerie-zoom" aria-hidden="true"><svg class="ic !w-3.5 !h-3.5"><use href="#i-search"/></svg></span>
            <figcaption class="galerie-caption">
              @if ($photo->lieu)
                <span class="galerie-lieu"><svg class="ic !w-3 !h-3"><use href="#i-pin"/></svg>{{ __($photo->lieu) }}</span>
              @endif
              <b>{{ __($photo->titre) }}</b>
              @if ($photo->legende)
                <small class="hidden sm:block line-clamp-2">{{ __($photo->legende) }}</small>
              @endif
            </figcaption>
          </figure>
        @endforeach
      </div>
    @else
      <div class="empty">
        <svg class="ic"><use href="#i-photo"/></svg>
        <h3>{{ __('Aucune photo dans cette catégorie') }}</h3>
        <p>{{ __('Découvrez toutes les photos de Baobab Free Life Travel ou explorez nos excursions.') }}</p>
        <div class="flex flex-wrap justify-center gap-2.5">
          @if ($categorieActive !== '')
            <a href="{{ route('galerie') }}" class="btn btn-p btn-s">{{ __('Toutes les photos') }}</a>
          @endif
          <a href="{{ route('excursions.index') }}" class="btn btn-ghost btn-s">{{ __('Voir les excursions') }}</a>
        </div>
      </div>
    @endif

    <div class="cta-band mt-12 flex flex-col md:flex-row md:items-end md:justify-between gap-5">
      <div>
        <h2>{{ __('Envie de vivre ces moments sur place ?') }}</h2>
        <p>{{ __('Choisissez une sortie ou envoyez vos envies à Idrisse : il prépare votre journée à votre rythme.') }}</p>
      </div>
      <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('excursions.index') }}" class="btn btn-white">{{ __('Explorer les sorties') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a href="{{ route('reservations.create') }}" class="btn" style="border:1px solid rgba(251,249,245,.34);color:#FBF9F5">{{ __('Faire une demande') }}</a>
      </div>
    </div>
  </div>
</main>
@endsection

@push('modals')
  @include('partials.lightbox', ['photosLightbox' => $photosLightbox])
@endpush
