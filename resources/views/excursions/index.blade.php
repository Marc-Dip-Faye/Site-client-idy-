@extends('layouts.app')

@section('page', 'excursions')
@section('title', 'Mes excursions au Sénégal — Idy, guide local')
@section('description', 'Parcourez nos excursions au Sénégal : Gorée, Lac Rose, Saloum, Lompoul et Saint-Louis. Choisissez votre prochaine expérience.')

@section('content')
<main class="pt-28 md:pt-32 pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <header class="max-w-3xl mb-9 md:mb-12">
      <p class="eyebrow">Nos excursions · Sénégal</p>
      <h1 class="display text-[clamp(36px,5vw,58px)]">On part où ?</h1>
      <p class="sec-sub text-base">Gorée, le Lac Rose, le Saloum… Choisissez votre prochaine sortie et partez les découvrir avec Idy.</p>
      <div class="hero-stats mt-7">
        <div><b>{{ $options['total'] }}</b><small>Itinéraires</small></div>
        <div><b>{{ count($options['regions']) }}</b><small>Régions</small></div>
      </div>
    </header>

    <section id="explorer" aria-label="Catalogue des excursions">
      <div class="sec-head">
        <div><h2 class="sec-title">Des idées de sorties</h2><p class="sec-sub">Filtrez par destination, durée ou envie du moment.</p></div>
        <a class="linkmore" href="{{ route('excursions.index') }}">Effacer les filtres <svg class="ic"><use href="#i-arrow"/></svg></a>
      </div>
      <form method="GET" action="{{ route('excursions.index') }}" role="search" class="mb-5">
        <div class="grid gap-2.5 md:grid-cols-[minmax(0,1fr)_auto_auto] items-center">
          <label class="searchbox" aria-label="Rechercher une excursion"><svg class="ic"><use href="#i-search"/></svg><input type="search" name="q" value="{{ $filtres->q }}" placeholder="Rechercher une excursion ou une région…"></label>
          <div class="sortbox md:w-[200px]"><select name="duree" aria-label="Filtrer par durée"><option value="">Toutes les durées</option>@foreach ($options['durees'] as $duree)<option value="{{ $duree['valeur'] }}" @selected($filtres->duree?->value === $duree['valeur'])>{{ $duree['libelle'] }}</option>@endforeach</select></div>
          <div class="sortbox md:w-[210px]"><select name="tri" aria-label="Trier les excursions">@foreach ($options['tris'] as $valeurTri => $libelleTri)<option value="{{ $valeurTri }}" @selected($filtres->tri->value === $valeurTri)>{{ $libelleTri }}</option>@endforeach</select></div>
        </div>
        <input type="hidden" name="categorie" value="{{ $filtres->categorie?->value }}">
        <input type="hidden" name="region" value="{{ $filtres->region }}">
        <div class="chiprow flex flex-nowrap overflow-x-auto gap-2 mt-3 pb-1 md:flex-wrap md:overflow-visible">
          <a class="chip {{ $filtres->categorie === null ? 'active' : '' }}" href="{{ route('excursions.index') }}">Toutes</a>
          @foreach ($options['categories'] as $categorie)<a class="chip {{ $filtres->categorie?->value === $categorie['valeur'] ? 'active' : '' }}" href="{{ route('excursions.index', array_filter(['categorie' => $categorie['valeur'], 'region' => $filtres->region])) }}">{{ $categorie['nom_court'] }}</a>@endforeach
        </div>
      </form>
      @include('partials.excursions.results')
    </section>
  </div>
</main>
@endsection
