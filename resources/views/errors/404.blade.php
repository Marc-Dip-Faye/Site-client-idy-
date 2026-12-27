@extends('layouts.app')

@section('title', __('Page introuvable — Baobab Free Life Travel'))

@section('content')
<main id="main" class="pt-[96px] md:pt-[132px] pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <div class="max-w-[540px] mx-auto bg-white border border-line rounded-[24px] p-7 md:p-10 text-center shadow-[0_12px_36px_rgba(23,38,47,0.05)]">
      <p class="eyebrow justify-center">{{ __('Erreur 404') }}</p>
      <h1 class="display text-[32px] md:text-[40px] mt-1">{{ __('Cette page est introuvable.') }}</h1>
      <p class="text-[14.5px] text-soft leading-relaxed mt-3">{{ __('Le lien a peut-être changé ou cette excursion n’est plus disponible.') }}</p>
      <div class="flex flex-wrap justify-center gap-2.5 mt-7">
        <a href="{{ route('home') }}" class="btn btn-clay">{{ __('Retour à l’accueil') }}</a>
        <a href="{{ route('excursions.index') }}" class="btn btn-ghost">{{ __('Voir les excursions') }}</a>
      </div>
    </div>
  </div>
</main>
@endsection
