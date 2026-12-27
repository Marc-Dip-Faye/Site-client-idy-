@extends('layouts.app')

@section('page', 'contact')
@section('title', __('Contacter Idrisse — Baobab Free Life Travel'))
@section('description', __('Une question sur un accueil ou une sortie au Sénégal ? Écrivez directement à Idrisse, guide officiel de Baobab Free Life Travel.'))

@section('content')
@php
    $whatsapp = preg_replace('/\D/', '', (string) ($agence['whatsapp'] ?? ''));
    $telephone = preg_replace('/\D/', '', (string) ($agence['telephone'] ?? $agence['whatsapp'] ?? ''));
    $telephoneAffiche = $agence['telephone'] ?? $agence['whatsapp'] ?? null;
@endphp
<main id="main" class="pt-[78px] md:pt-[108px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <header class="max-w-3xl mb-8 md:mb-12">
      <p class="eyebrow"><span class="idy-live-dot"></span>Baobab Free Life Travel · {{ __('Un mot à Idrisse') }}</p>
      <h1 class="display text-[clamp(32px,5.5vw,56px)]">{{ __('Parlons de votre prochaine sortie.') }}</h1>
      <p class="sec-sub text-[15.5px]">{{ __('Une question, une envie sur mesure ou un doute sur une date ? Écrivez-moi, je vous réponds sous 24 h ouvrées.') }}</p>
    </header>

    <div class="grid gap-8 lg:grid-cols-[.92fr_1.08fr] lg:gap-14 items-start">
      <section>
        <div class="flex flex-col gap-3">
          @if ($whatsapp)
            <a class="citem citem-wa" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode(__('Bonjour Idrisse (Baobab Free Life Travel), je souhaite des informations sur vos excursions au Sénégal.')) }}" target="_blank" rel="noopener">
              <span class="tile"><svg class="ic"><use href="#i-wa"/></svg></span>
              <span class="flex-1"><small>{{ __('Contacter via WhatsApp · le plus rapide') }}</small><b>{{ $agence['whatsapp'] }}</b></span>
              <svg class="ic !w-4 !h-4 text-faint"><use href="#i-arrow"/></svg>
            </a>
          @endif
          @if ($telephone)
            <a class="citem" href="tel:+{{ $telephone }}">
              <span class="tile"><svg class="ic"><use href="#i-phone"/></svg></span>
              <span class="flex-1"><small>{{ __('Téléphone') }}</small><b>{{ $telephoneAffiche }}</b></span>
              <svg class="ic !w-4 !h-4 text-faint"><use href="#i-arrow"/></svg>
            </a>
          @endif
          @if (filled($agence['email'] ?? null))
            <a class="citem" href="mailto:{{ $agence['email'] }}">
              <span class="tile"><svg class="ic"><use href="#i-mail"/></svg></span>
              <span class="flex-1"><small>{{ __('Email') }}</small><b>{{ $agence['email'] }}</b></span>
              <svg class="ic !w-4 !h-4 text-faint"><use href="#i-arrow"/></svg>
            </a>
          @endif
          <div class="citem">
            <span class="tile"><svg class="ic"><use href="#i-clock"/></svg></span>
            <span><small>{{ __('Disponibilité') }}</small><b>{{ $agence['horaires'] ?? __('Lundi – samedi, 8h30 à 19h00 (GMT)') }}</b></span>
          </div>
          <div class="citem">
            <span class="tile"><svg class="ic"><use href="#i-pin"/></svg></span>
            <span><small>{{ __('Rendez-vous') }}</small><b>{{ __('Prise en charge confirmée selon votre hôtel ou lieu choisi.') }}</b></span>
          </div>
        </div>

        <!-- Questions fréquentes accordéon -->
        <div class="mt-8">
          <p class="eyebrow">{{ __('Questions fréquentes') }}</p>
          <div class="flex flex-col gap-2.5 mt-2">
            <details class="faq-item">
              <summary><span>{{ __('Dois-je payer en ligne lors de ma demande ?') }}</span><svg class="ic"><use href="#i-chev"/></svg></summary>
              <p>{{ __('Non. Votre demande ne vous engage à rien : Idrisse vérifie la disponibilité, vous confirme le tarif clair et vous organisez le règlement (Wave, Orange Money, Free Money ou carte) une fois tout validé ensemble.') }}</p>
            </details>
            <details class="faq-item">
              <summary><span>{{ __('Peut-on faire une sortie privée ou en famille ?') }}</span><svg class="ic"><use href="#i-chev"/></svg></summary>
              <p>{{ __('Oui, bien sûr ! Indiquez-le simplement dans votre message ou dans le formulaire de demande afin qu’Idrisse adapte le rythme, le véhicule et les étapes.') }}</p>
            </details>
            <details class="faq-item">
              <summary><span>{{ __('Où se fait le départ de l’excursion ?') }}</span><svg class="ic"><use href="#i-chev"/></svg></summary>
              <p>{{ __('Le lieu de prise en charge (votre hôtel, Dakar, Saly ou un point de rendez-vous précis) est défini directement avec Idrisse lors de la confirmation.') }}</p>
            </details>
          </div>
        </div>
      </section>

      <section class="formcard">
        <p class="eyebrow">{{ __('Message direct') }}</p>
        <h2 class="sec-title !text-[26px]">{{ __('Écrire à Idrisse') }}</h2>
        <p class="sec-sub mb-6">{{ __('Précisez vos dates ou votre question pour recevoir une réponse personnalisée.') }}</p>
        @if ($whatsapp || filled($agence['email'] ?? null))
          <form id="contactWhatsAppForm" data-whatsapp="{{ $whatsapp }}" data-email="{{ $agence['email'] ?? '' }}" novalidate>
            <div class="field"><label for="contact-name">{{ __('Nom complet') }}</label><input id="contact-name" data-contact-name type="text" placeholder="{{ __('Votre nom') }}" autocomplete="name" required><small class="err">{{ __('Indiquez votre nom.') }}</small></div>
            <div class="field"><label for="contact-email">{{ __('Adresse email') }} <span class="text-faint font-normal">({{ __('facultatif') }})</span></label><input id="contact-email" data-contact-email type="email" placeholder="{{ __('vous@exemple.com') }}" autocomplete="email"><small class="err">{{ __('Adresse email invalide.') }}</small></div>
            <div class="field"><label for="contact-message">{{ __('Votre message') }}</label><textarea id="contact-message" data-contact-message placeholder="{{ __('Votre question ou demande particulière…') }}" required></textarea><small class="err">{{ __('Votre message doit contenir au moins 10 caractères.') }}</small></div>
            <p class="formnote mb-4"><svg class="ic"><use href="#i-shield"/></svg>{{ __('Vos informations servent uniquement à répondre à votre demande.') }}</p>
            <button class="btn {{ $whatsapp ? 'btn-wa' : 'btn-clay' }} w-full" type="submit"><svg class="ic"><use href="{{ $whatsapp ? '#i-wa' : '#i-mail' }}"/></svg>{{ $whatsapp ? __('Écrire à Idrisse sur WhatsApp') : __('Préparer un email pour Idrisse') }}</button>
          </form>
          <div class="cta-band mt-6">
            <h2 class="!text-[23px]">{{ __('Vous savez déjà où partir ?') }}</h2>
            <p class="!text-[13.5px]">{{ __('Choisissez votre date et le nombre de voyageurs en moins d’une minute.') }}</p>
            <a class="btn btn-white btn-s mt-4" href="{{ route('reservations.create') }}">{{ __('Demander une sortie') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
          </div>
        @else
          <div class="empty !border-0 !p-4">
            <svg class="ic"><use href="#i-send"/></svg>
            <h3>{{ __('Envoyer une demande en ligne') }}</h3>
            <p>{{ __('Choisissez une sortie, vos dates et le nombre de voyageurs : Idrisse vous recontacte sous 24 h ouvrées.') }}</p>
            <a class="btn btn-clay" href="{{ route('reservations.create') }}">{{ __('Demander une sortie') }} <svg class="ic"><use href="#i-arrow"/></svg></a>
          </div>
        @endif
      </section>
    </div>
  </div>
</main>
@endsection
