@extends('layouts.app')

@php
    $guidePhotoSource = $agence['guide_photo'] ?? '/photo/guide-idrissa.jpg';
    $guidePhoto = \App\Models\Excursion::optimiserUrlPhoto($guidePhotoSource, 960);
    $guidePhotoSm = \App\Models\Excursion::optimiserUrlPhoto($guidePhotoSource, 640);
@endphp

@section('page', 'organisation')
@section('title', 'Le guide — Idy, guide local au Sénégal')
@section('description', 'Découvrez l’approche d’Idy, guide local au Sénégal, et comment se passe une sortie avec lui.')

@section('content')
<main id="main" class="pt-[78px] md:pt-[108px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <header class="max-w-3xl mb-8 md:mb-12">
      <p class="eyebrow"><span class="idy-live-dot"></span>Votre guide local</p>
      <h1 class="display text-[clamp(32px,5.5vw,56px)]">Un guide local, un vrai moment de partage.</h1>
      <p class="sec-sub text-[15.5px]">{{ $agence['guide_bio'] ?? 'Je m’appelle Idy. Je vous accompagne pour découvrir le Sénégal loin des visites pressées, avec ses histoires, ses paysages et ses rencontres.' }}</p>
    </header>

    <div class="grid gap-8 lg:grid-cols-[.88fr_1.12fr] lg:gap-14 items-start">
      <figure class="hero-figure img-frame !aspect-[4/5]">
        <img
          data-img
          src="{{ $guidePhoto }}"
          srcset="{{ $guidePhotoSm }} 640w, {{ $guidePhoto }} 960w"
          sizes="(max-width: 1023px) 94vw, 460px"
          alt="Idrissa (Idy), votre guide local au Sénégal"
          width="729"
          height="1296"
          class="!object-[center_68%]"
          fetchpriority="high"
          decoding="async">
        <svg class="scene img-fallback" aria-hidden="true"><use href="#scene-goree"/></svg>
        <figcaption class="hero-caption">
          <div>
            <h2>Idrissa (Idy) · Guide au Sénégal</h2>
            <p>Des sorties en petit groupe ou privées, toute l’année.</p>
          </div>
        </figcaption>
      </figure>

      <div>
        <div class="grid sm:grid-cols-2 gap-4">
          <article class="step-card">
            <span class="why-tile"><svg class="ic"><use href="#i-compass"/></svg></span>
            <h3>Des lieux que je connais</h3>
            <p>Je partage les histoires, les repères et les petites adresses qui rendent chaque endroit unique.</p>
          </article>
          <article class="step-card">
            <span class="why-tile"><svg class="ic"><use href="#i-users"/></svg></span>
            <h3>À taille humaine</h3>
            <p>Les sorties se font en petit groupe, avec le temps de poser vos questions et de profiter.</p>
          </article>
          <article class="step-card">
            <span class="why-tile"><svg class="ic"><use href="#i-shield"/></svg></span>
            <h3>Pas de mauvaise surprise</h3>
            <p>Durée, programme et prestations sont visibles sur la fiche. On confirme le tarif et les détails ensemble avant le départ.</p>
          </article>
          <article class="step-card">
            <span class="why-tile"><svg class="ic"><use href="#i-wa"/></svg></span>
            <h3>Un contact direct</h3>
            <p>Vous échangez directement avec moi avant de partir pour adapter la sortie à vos envies.</p>
          </article>
        </div>

        <div class="mt-6 bg-white border border-line rounded-[22px] p-5 md:p-6">
          <p class="eyebrow">Comment se déroule une sortie</p>
          <ol class="mt-3 space-y-4 text-[14px] text-soft">
            <li class="flex gap-3.5"><span class="step-num !mb-0 shrink-0">1</span><div><b class="text-ink block">Vous choisissez une idée</b><span class="block mt-0.5">Sélectionnez une excursion ou écrivez-moi si vous avez une envie sur mesure.</span></div></li>
            <li class="flex gap-3.5"><span class="step-num !mb-0 shrink-0">2</span><div><b class="text-ink block">On valide ensemble sous 24 h</b><span class="block mt-0.5">Je vous confirme la disponibilité, le tarif clair et le lieu de prise en charge.</span></div></li>
            <li class="flex gap-3.5"><span class="step-num !mb-0 shrink-0">3</span><div><b class="text-ink block">On part à votre rythme</b><span class="block mt-0.5">Rendez-vous le jour J : je vous accompagne du départ jusqu’au retour.</span></div></li>
          </ol>
          <div class="flex flex-wrap items-center gap-2 mt-5 pt-4 border-t border-line text-[11.5px] text-faint">
            <span class="mr-1 font-medium">Paiements acceptés :</span>
            @foreach ($agence['paiements'] ?? ['Wave', 'Orange Money', 'Free Money', 'Visa', 'Mastercard'] as $paiement)
              <span class="paypill">{{ $paiement }}</span>
            @endforeach
          </div>
        </div>

        <div class="cta-band mt-6">
          <h2>On découvre le Sénégal ensemble ?</h2>
          <p>Parcourez les sorties proposées ou envoyez-moi un message pour en parler.</p>
          <div class="flex flex-wrap gap-2.5 mt-5">
            <a class="btn btn-white" href="{{ route('excursions.index') }}">Voir les sorties <svg class="ic"><use href="#i-arrow"/></svg></a>
            <a class="btn" style="border:1px solid rgba(251,249,245,.34);color:#FBF9F5" href="{{ route('reservations.create') }}">Faire une demande</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
