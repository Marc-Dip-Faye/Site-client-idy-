@extends('layouts.app')

@section('title', __('Session expirée — Baobab Free Life Travel'))

@section('content')
<main id="main" class="pt-[96px] md:pt-[132px] pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <div class="max-w-[540px] mx-auto bg-white border border-line rounded-[24px] p-7 md:p-10 text-center shadow-[0_12px_36px_rgba(23,38,47,0.05)]">
      <p class="eyebrow justify-center">{{ __('Session expirée') }}</p>
      <h1 class="display text-[30px] md:text-[38px] mt-1">{{ __('Veuillez actualiser la page.') }}</h1>
      <p class="text-[14.5px] text-soft leading-relaxed mt-3">{{ __('La page est restée ouverte trop longtemps. Revenez en arrière, rechargez puis renvoyez le formulaire.') }}</p>
      <div class="flex flex-wrap justify-center gap-2.5 mt-7">
        <a href="{{ url()->previous() ?: route('home') }}" class="btn btn-clay">{{ __('Réessayer') }}</a>
        <a href="{{ route('home') }}" class="btn btn-ghost">{{ __('Accueil') }}</a>
      </div>
    </div>
  </div>
</main>
@endsection
