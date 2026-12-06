@extends('layouts.app')

@section('page', 'organisation')
@section('title', 'Le guide — Idy, guide local au Sénégal')
@section('description', 'Découvrez l’approche d’Idy, guide local au Sénégal, et comment se passe une sortie avec lui.')

@section('content')
<main class="pt-28 md:pt-32 pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <header class="max-w-3xl mb-12 md:mb-16">
      <p class="eyebrow">Le guide</p>
      <h1 class="display text-[clamp(36px,5vw,58px)]">Un guide local, un vrai moment de partage.</h1>
      <p class="sec-sub text-base">Je m’appelle Idy. Je vous accompagne pour découvrir les lieux, comprendre leur histoire et profiter de la journée sans vous presser.</p>
    </header>
    <div class="grid gap-10 lg:grid-cols-[.85fr_1.15fr] lg:gap-16 items-start">
      <figure class="hero-figure" style="aspect-ratio:4/5"><img src="{{ config('teranga.regions.Dakar.photo') }}" alt="{{ config('teranga.regions.Dakar.photo_alt') }}" loading="lazy"><figcaption class="hero-caption"><div><h2>À taille humaine</h2><p>Des départs en petit groupe, toute l’année.</p></div></figcaption></figure>
      <div class="grid sm:grid-cols-2 gap-x-8 gap-y-9 pt-2">
        <article class="whycard"><span class="why-tile"><svg class="ic"><use href="#i-compass"/></svg></span><h2>Des lieux que je connais</h2><p>Je vous partage les histoires, les repères et les petites choses qui rendent chaque endroit unique.</p></article>
        <article class="whycard"><span class="why-tile"><svg class="ic"><use href="#i-users"/></svg></span><h2>Un moment à taille humaine</h2><p>Les sorties se font en petit groupe. Vous avez le temps de poser vos questions et de profiter.</p></article>
        <article class="whycard"><span class="why-tile"><svg class="ic"><use href="#i-shield"/></svg></span><h2>Pas de mauvaise surprise</h2><p>Durée, tarif et prestations sont visibles sur la fiche. On confirme ensemble avant le départ.</p></article>
        <article class="whycard"><span class="why-tile"><svg class="ic"><use href="#i-card"/></svg></span><h2>Un contact direct</h2><p>Vous échangez avec moi avant de réserver : pour choisir la sortie ou poser vos questions.</p></article>
        <div class="sm:col-span-2 cta-band mt-2"><h2>On découvre le Sénégal ensemble ?</h2><p>Parcourez les sorties proposées ou envoyez-moi un message pour en parler.</p><a class="btn btn-white mt-5" href="{{ route('excursions.index') }}">Voir les sorties <svg class="ic"><use href="#i-arrow"/></svg></a></div>
      </div>
    </div>
  </div>
</main>
@endsection
