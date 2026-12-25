@extends('layouts.app')

@section('page', 'contact')
@section('title', 'Contacter Idy — Guide au Sénégal')
@section('description', 'Une question sur une sortie au Sénégal ? Écrivez directement à Idy, votre guide local.')

@section('content')
@php
    $whatsapp = preg_replace('/\D/', '', (string) ($agence['whatsapp'] ?? ''));
    $telephone = preg_replace('/\D/', '', (string) ($agence['telephone'] ?? $agence['whatsapp'] ?? ''));
    $telephoneAffiche = $agence['telephone'] ?? $agence['whatsapp'] ?? null;
@endphp
<main id="main" class="pt-[78px] md:pt-[108px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <header class="max-w-3xl mb-8 md:mb-12">
      <p class="eyebrow"><span class="idy-live-dot"></span>Un mot à Idy</p>
      <h1 class="display text-[clamp(32px,5.5vw,56px)]">Parlons de votre prochaine sortie.</h1>
      <p class="sec-sub text-[15.5px]">Une question, une envie sur mesure ou un doute sur une date ? Écrivez-moi, je vous réponds sous 24 h ouvrées.</p>
    </header>

    <div class="grid gap-8 lg:grid-cols-[.92fr_1.08fr] lg:gap-14 items-start">
      <section>
        <div class="flex flex-col gap-3">
          @if ($whatsapp)
            <a class="citem citem-wa" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Bonjour Idy, je souhaite des informations sur vos excursions au Sénégal.') }}" target="_blank" rel="noopener">
              <span class="tile"><svg class="ic"><use href="#i-wa"/></svg></span>
              <span class="flex-1"><small>Contacter via WhatsApp · le plus rapide</small><b>{{ $agence['whatsapp'] }}</b></span>
              <svg class="ic !w-4 !h-4 text-faint"><use href="#i-arrow"/></svg>
            </a>
          @endif
          @if ($telephone)
            <a class="citem" href="tel:+{{ $telephone }}">
              <span class="tile"><svg class="ic"><use href="#i-phone"/></svg></span>
              <span class="flex-1"><small>Téléphone</small><b>{{ $telephoneAffiche }}</b></span>
              <svg class="ic !w-4 !h-4 text-faint"><use href="#i-arrow"/></svg>
            </a>
          @endif
          @if (filled($agence['email'] ?? null))
            <a class="citem" href="mailto:{{ $agence['email'] }}">
              <span class="tile"><svg class="ic"><use href="#i-mail"/></svg></span>
              <span class="flex-1"><small>Email</small><b>{{ $agence['email'] }}</b></span>
              <svg class="ic !w-4 !h-4 text-faint"><use href="#i-arrow"/></svg>
            </a>
          @endif
          <div class="citem">
            <span class="tile"><svg class="ic"><use href="#i-clock"/></svg></span>
            <span><small>Disponibilité</small><b>{{ $agence['horaires'] ?? 'Lundi – samedi, 8h30 à 19h00 (GMT)' }}</b></span>
          </div>
          <div class="citem">
            <span class="tile"><svg class="ic"><use href="#i-pin"/></svg></span>
            <span><small>Rendez-vous</small><b>Prise en charge confirmée selon votre hôtel ou lieu choisi.</b></span>
          </div>
        </div>

        <!-- Questions fréquentes accordéon -->
        <div class="mt-8">
          <p class="eyebrow">Questions fréquentes</p>
          <div class="flex flex-col gap-2.5 mt-2">
            <details class="faq-item">
              <summary><span>Dois-je payer en ligne lors de ma demande ?</span><svg class="ic"><use href="#i-chev"/></svg></summary>
              <p>Non. Votre demande ne vous engage à rien : Idy vérifie la disponibilité, vous confirme le tarif clair et vous organisez le règlement (Wave, Orange Money, Free Money ou carte) une fois tout validé ensemble.</p>
            </details>
            <details class="faq-item">
              <summary><span>Peut-on faire une sortie privée ou en famille ?</span><svg class="ic"><use href="#i-chev"/></svg></summary>
              <p>Oui, bien sûr ! Indiquez-le simplement dans votre message ou dans le formulaire de demande afin qu’Idy adapte le rythme, le véhicule et les étapes.</p>
            </details>
            <details class="faq-item">
              <summary><span>Où se fait le départ de l’excursion ?</span><svg class="ic"><use href="#i-chev"/></svg></summary>
              <p>Le lieu de prise en charge (votre hôtel, Dakar, Saly ou un point de rendez-vous précis) est défini directement avec Idy lors de la confirmation.</p>
            </details>
          </div>
        </div>
      </section>

      <section class="formcard">
        <p class="eyebrow">Message direct</p>
        <h2 class="sec-title !text-[26px]">Écrire à Idy</h2>
        <p class="sec-sub mb-6">Précisez vos dates ou votre question pour recevoir une réponse personnalisée.</p>
        @if ($whatsapp || filled($agence['email'] ?? null))
          <form id="contactWhatsAppForm" data-whatsapp="{{ $whatsapp }}" data-email="{{ $agence['email'] ?? '' }}" novalidate>
            <div class="field"><label for="contact-name">Nom complet</label><input id="contact-name" data-contact-name type="text" placeholder="Votre nom" autocomplete="name" required><small class="err">Indiquez votre nom.</small></div>
            <div class="field"><label for="contact-email">Adresse email <span class="text-faint font-normal">(facultatif)</span></label><input id="contact-email" data-contact-email type="email" placeholder="vous@exemple.com" autocomplete="email"><small class="err">Adresse email invalide.</small></div>
            <div class="field"><label for="contact-message">Votre message</label><textarea id="contact-message" data-contact-message placeholder="Votre question ou demande particulière…" required></textarea><small class="err">Votre message doit contenir au moins 10 caractères.</small></div>
            <p class="formnote mb-4"><svg class="ic"><use href="#i-shield"/></svg>Vos informations servent uniquement à répondre à votre demande.</p>
            <button class="btn {{ $whatsapp ? 'btn-wa' : 'btn-clay' }} w-full" type="submit"><svg class="ic"><use href="{{ $whatsapp ? '#i-wa' : '#i-mail' }}"/></svg>{{ $whatsapp ? 'Écrire à Idy sur WhatsApp' : 'Préparer un email pour Idy' }}</button>
          </form>
          <div class="cta-band mt-6">
            <h2 class="!text-[23px]">Vous savez déjà où partir ?</h2>
            <p class="!text-[13.5px]">Choisissez votre date et le nombre de voyageurs en moins d’une minute.</p>
            <a class="btn btn-white btn-s mt-4" href="{{ route('reservations.create') }}">Demander une sortie <svg class="ic"><use href="#i-arrow"/></svg></a>
          </div>
        @else
          <div class="empty !border-0 !p-4">
            <svg class="ic"><use href="#i-send"/></svg>
            <h3>Envoyer une demande en ligne</h3>
            <p>Choisissez une sortie, vos dates et le nombre de voyageurs : Idy vous recontacte sous 24 h ouvrées.</p>
            <a class="btn btn-clay" href="{{ route('reservations.create') }}">Demander une sortie <svg class="ic"><use href="#i-arrow"/></svg></a>
          </div>
        @endif
      </section>
    </div>
  </div>
</main>
@endsection
