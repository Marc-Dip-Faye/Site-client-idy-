@extends('layouts.app')

@section('page', 'excursions')
@section('title', __('Excursions au Sénégal — Baobab Free Life Travel'))
@section('description', __('Parcourez nos excursions au Sénégal : Gorée, Lac Rose, Saloum, Lompoul et Saint-Louis. Choisissez votre prochaine expérience.'))

@section('content')
<main id="main" class="pt-[70px] md:pt-[108px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <header class="mb-4 md:mb-10 flex flex-col md:flex-row md:items-end md:justify-between gap-3">
      <div class="max-w-2xl">
        <p class="eyebrow">{{ __('Catalogue') }} · {{ $options['total'] }} {{ __('sorties') }} · {{ count($options['regions']) }} {{ __('régions') }}</p>
        <h1 class="display text-[clamp(30px,5.5vw,56px)]">{{ __('On part où ?') }}</h1>
        <p class="sec-sub hidden sm:block">{{ __('Gorée, le Lac Rose, le Saloum, Saint-Louis… choisissez votre prochaine sortie avec Idrisse.') }}</p>
      </div>
      <div class="hero-stats hidden md:flex">
        <div><b>{{ $options['total'] }}</b><small>{{ __('Sorties') }}</small></div>
        <div><b>{{ count($options['regions']) }}</b><small>{{ __('Régions') }}</small></div>
      </div>
    </header>

    <section id="explorer" aria-label="{{ __('Catalogue des excursions') }}">
      @if (count($options['regions']) > 0)
        <div class="chiprow flex flex-nowrap overflow-x-auto items-center gap-2 -mx-4 px-4 pb-2 mb-3 md:flex-wrap md:overflow-visible md:mx-0 md:px-0" id="regionRow" aria-label="{{ __('Filtrer par région') }}">
          <a class="chip {{ $filtres->region === null ? 'active' : '' }}" href="{{ route('excursions.index') }}" data-region-pill="">{{ __('Toutes les régions') }}</a>
          @foreach ($options['regions'] as $region)
            <a class="chip {{ $filtres->region === $region['valeur'] ? 'active' : '' }}" href="{{ route('excursions.index', ['region' => $region['valeur']]) }}" data-region-pill="{{ $region['valeur'] }}">{{ $region['valeur'] }} <span class="text-[11px] opacity-65 num">{{ $region['total'] }}</span></a>
          @endforeach
        </div>
      @endif

      <form id="filtresForm" method="GET" action="{{ route('excursions.index') }}" role="search" class="mb-2">
        <div class="grid gap-2.5 md:grid-cols-[minmax(0,1fr)_200px_210px] items-center">
          <label class="searchbox" aria-label="{{ __('Rechercher une excursion') }}">
            <svg class="ic"><use href="#i-search"/></svg>
            <input type="search" id="searchInput" name="q" value="{{ $filtres->q }}" placeholder="{{ __('Rechercher une excursion ou une région…') }}" autocomplete="off">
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
          <a class="chip {{ $filtres->aDesFiltres() ? '' : 'active' }}" href="{{ route('excursions.index') }}" data-categorie="">{{ __('Toutes') }}</a>
          @foreach ($options['categories'] as $categorie)
            <a class="chip {{ $filtres->categorie?->value === $categorie['valeur'] ? 'active' : '' }}" href="{{ route('excursions.index', array_filter(['categorie' => $categorie['valeur'], 'region' => $filtres->region])) }}" data-categorie="{{ $categorie['valeur'] }}">{{ $categorie['nom_court'] }}</a>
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
    </section>
  </div>
</main>
@endsection
