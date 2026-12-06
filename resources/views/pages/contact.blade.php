@extends('layouts.app')

@section('page', 'contact')
@section('title', 'Contacter Idy — Guide au Sénégal')
@section('description', 'Une question sur une sortie au Sénégal ? Écrivez directement à Idy, votre guide local.')

@section('content')
@php($whatsapp = preg_replace('/\D/', '', (string) ($agence['whatsapp'] ?? '')))
<main class="pt-28 md:pt-32 pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <header class="max-w-3xl mb-10 md:mb-14"><p class="eyebrow">Un mot à Idy</p><h1 class="display text-[clamp(36px,5vw,58px)]">Parlons de votre prochaine sortie.</h1><p class="sec-sub text-base">Une question ou une envie particulière ? Écrivez-moi, je vous réponds sous 24 h ouvrées.</p></header>
    <div class="grid gap-10 lg:grid-cols-[.9fr_1.1fr] lg:gap-16 items-start">
      <section>
        <div class="flex flex-col gap-6">
          @if ($whatsapp)
            <a class="citem" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><span class="tile"><svg class="ic"><use href="#i-wa"/></svg></span><span><small>WhatsApp</small><b>{{ $agence['whatsapp'] }}</b></span></a>
          @endif
          @if (filled($agence['email'] ?? null))
            <a class="citem" href="mailto:{{ $agence['email'] }}"><span class="tile"><svg class="ic"><use href="#i-mail"/></svg></span><span><small>Email</small><b>{{ $agence['email'] }}</b></span></a>
          @endif
          <div class="citem"><span class="tile"><svg class="ic"><use href="#i-pin"/></svg></span><span><small>Rendez-vous</small><b>Le point de départ dépend de l’excursion choisie.</b></span></div>
        </div>
        <div class="cta-band mt-10"><h2>Vous avez déjà une idée ?</h2><p>Indiquez la date et le nombre de voyageurs pour demander une réservation.</p><a class="btn btn-white mt-5" href="{{ route('reservations.create') }}">Demander une réservation <svg class="ic"><use href="#i-arrow"/></svg></a></div>
      </section>
      <section class="formcard">
        <h2 class="sec-title">Écrivez-nous</h2><p class="sec-sub mb-6">Pour une réponse rapide, vous pouvez également nous écrire sur WhatsApp.</p>
        @if ($whatsapp || filled($agence['email'] ?? null))
        <form id="contactWhatsAppForm" data-whatsapp="{{ $whatsapp }}" data-email="{{ $agence['email'] ?? '' }}">
          <div class="field"><label for="contact-name">Nom complet</label><input id="contact-name" type="text" placeholder="Votre nom" autocomplete="name" required></div>
          <div class="field"><label for="contact-email">Adresse email</label><input id="contact-email" type="email" placeholder="vous@exemple.com" autocomplete="email"></div>
          <div class="field"><label for="contact-message">Votre message</label><textarea id="contact-message" placeholder="Votre question ou demande particulière…" required></textarea></div>
          <p class="formnote mb-4"><svg class="ic"><use href="#i-shield"/></svg>Vos informations servent uniquement à répondre à votre demande.</p>
          <button class="btn btn-p w-full" type="submit"><svg class="ic"><use href="{{ $whatsapp ? '#i-wa' : '#i-mail' }}"/></svg>{{ $whatsapp ? 'Écrire à Idy sur WhatsApp' : 'Préparer un email pour Idy' }}</button>
        </form>
        @else
          <div class="empty"><svg class="ic"><use href="#i-mail"/></svg><h3>Le contact direct arrive bientôt</h3><p>En attendant, envoyez une demande de sortie pour qu’Idy puisse vous recontacter.</p><a class="btn btn-p" href="{{ route('reservations.create') }}">Demander une sortie</a></div>
        @endif
      </section>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
document.getElementById('contactWhatsAppForm')?.addEventListener('submit', function (event) {
  event.preventDefault();
  const form = event.currentTarget;
  const nom = document.getElementById('contact-name').value.trim();
  const email = document.getElementById('contact-email').value.trim();
  const message = document.getElementById('contact-message').value.trim();
  const texte = [`Bonjour, je m'appelle ${nom}.`, email ? `Mon email : ${email}.` : '', message].filter(Boolean).join('\n');
  if (form.dataset.whatsapp) {
    window.open(`https://wa.me/${form.dataset.whatsapp}?text=${encodeURIComponent(texte)}`, '_blank', 'noopener');
  } else {
    const sujet = encodeURIComponent('Message depuis le site d’Idy');
    window.location.href = `mailto:${form.dataset.email}?subject=${sujet}&body=${encodeURIComponent(texte)}`;
  }
});
</script>
@endpush
