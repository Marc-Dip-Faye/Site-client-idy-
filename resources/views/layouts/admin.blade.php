@php
    $navActive = trim($__env->yieldContent('admin_nav'));
    $demandesAttente = \App\Models\Reservation::avecStatut(\App\Enums\StatutReservation::EnAttente)->count();
    $demandesNonLues = \App\Models\Reservation::nonLues()->count();
    $compteurBadge = $demandesNonLues > 0 ? $demandesNonLues : $demandesAttente;
    $guideNom = auth()->user()?->name ?? 'Idrisse';
    $guideInitiale = mb_strtoupper(mb_substr($guideNom, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0D252C">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Baobab Admin">
<title>@yield('title', 'Baobab Free Life Travel — Administration')</title>
<link rel="manifest" href="/admin-manifest.webmanifest?v=baobab2">
<link rel="icon" type="image/png" sizes="192x192" href="/icons/admin-icon-192.png?v=baobab2">
<link rel="apple-touch-icon" sizes="180x180" href="/icons/admin-apple-touch-icon.png?v=baobab2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap" rel="stylesheet"></noscript>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mist text-ink font-sans antialiased" data-admin-poll="{{ route('admin.reservations.non-lues') }}" data-initial-unread="{{ $demandesNonLues }}">

@include('partials.svg-sprite')

<div class="admin-shell">
  <!-- Barre latérale desktop -->
  <aside class="admin-sidebar hidden lg:flex flex-col">
    <div class="px-5 py-5 border-b border-white/10">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
        <span class="brand-mark !w-10 !h-10 !text-[22px] shadow-[0_6px_16px_rgba(0,0,0,0.28)] shrink-0">B</span>
        <span class="brand-lockup min-w-0">
          <span class="brand-name !text-mist !text-[16px] !whitespace-normal !leading-[1.15]">Baobab Free Life Travel</span>
          <small class="!text-white/55">Espace Idrisse · Admin</small>
        </span>
      </a>
    </div>

    <nav class="flex-1 px-3 py-3 flex flex-col gap-0.5 overflow-y-auto" aria-label="Navigation administration">
      <p class="admin-nav-group !pt-2">Activité</p>
      <a class="admin-nav-link {{ $navActive === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <svg class="ic"><use href="#i-home"/></svg><span>Tableau de bord</span>
      </a>
      <a class="admin-nav-link {{ $navActive === 'reservations' ? 'active' : '' }}" href="{{ route('admin.reservations.index') }}">
        <svg class="ic"><use href="#i-ticket"/></svg>
        <span class="flex-1">Demandes</span>
        <span class="admin-badge {{ $compteurBadge > 0 ? '' : 'hidden' }}" data-admin-badge>{{ $compteurBadge }}</span>
      </a>
      <a class="admin-nav-link {{ $navActive === 'avis' ? 'active' : '' }}" href="{{ route('admin.avis.index') }}">
        <svg class="ic"><use href="#i-star"/></svg><span>Avis du public</span>
      </a>

      <p class="admin-nav-group">Contenu du site</p>
      <a class="admin-nav-link {{ $navActive === 'excursions' ? 'active' : '' }}" href="{{ route('admin.excursions.index') }}">
        <svg class="ic"><use href="#i-compass"/></svg><span>Excursions</span>
      </a>
      <a class="admin-nav-link {{ $navActive === 'destinations' ? 'active' : '' }}" href="{{ route('admin.destinations.index') }}">
        <svg class="ic"><use href="#i-map"/></svg><span>Destinations / Lieux</span>
      </a>
      <a class="admin-nav-link {{ $navActive === 'galerie' ? 'active' : '' }}" href="{{ route('admin.galerie.index') }}">
        <svg class="ic"><use href="#i-photo"/></svg><span>Galerie photos</span>
      </a>

      <p class="admin-nav-group">Configuration</p>
      <a class="admin-nav-link {{ $navActive === 'parametres' ? 'active' : '' }}" href="{{ route('admin.parametres.edit') }}">
        <svg class="ic"><use href="#i-user"/></svg><span>Paramètres & profil</span>
      </a>
    </nav>

    <div class="p-3.5 border-t border-white/10 space-y-2.5">
      <div class="flex items-center gap-2.5 px-2.5 py-2 rounded-[14px] bg-white/[0.06] border border-white/[0.07]">
        <span class="w-8 h-8 rounded-[10px] bg-clay text-white font-serif text-[17px] grid place-items-center shrink-0">{{ $guideInitiale }}</span>
        <div class="min-w-0 flex-1">
          <b class="block text-[12.5px] text-mist truncate leading-tight">{{ $guideNom }}</b>
          <small class="block text-[11px] text-white/55 truncate">{{ auth()->user()?->email }}</small>
        </div>
      </div>

      <button type="button" class="admin-nav-link w-full justify-center !py-2 !px-3 !text-[12.5px] !bg-clay/25 !text-mist !border !border-clay/40 hover:!bg-clay/40 hidden" data-pwa-install data-pwa-footer-btn>
        <svg class="ic !w-3.5 !h-3.5"><use href="#i-plus"/></svg><span>Installer l’app Admin</span>
      </button>

      <div class="flex items-center gap-1.5">
        <a class="admin-nav-link flex-1 justify-center !py-2 !px-2.5 !text-[12.5px] !bg-white/[0.06] !text-white/85 hover:!bg-white/[0.12]" href="{{ route('home') }}" target="_blank" rel="noopener">
          <svg class="ic !w-3.5 !h-3.5"><use href="#i-arrow"/></svg><span>Site public</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="admin-nav-link !py-2 !px-2.5 !text-[12.5px] !text-white/60 hover:!text-white hover:!bg-white/[0.1]" title="Déconnexion" aria-label="Déconnexion">
            <svg class="ic !w-4 !h-4"><use href="#i-x"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- Zone principale -->
  <div class="admin-main flex-1 min-w-0">
    <!-- En-tête mobile admin -->
    <header class="admin-topbar lg:hidden">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
        <span class="brand-mark !w-8 !h-8 !text-[17px] shrink-0">B</span>
        <span class="leading-none min-w-0">
          <span class="font-serif text-[16px] font-medium text-ink block truncate">Baobab Free Life</span>
          <small class="text-[9.5px] text-faint font-medium tracking-[.04em] uppercase">Admin · Idrisse</small>
        </span>
      </a>
      <div class="flex items-center gap-1.5">
        <button type="button" class="btn btn-ghost !h-9 !px-2.5 !text-[11.5px] hidden" data-pwa-install data-pwa-footer-btn>Installer</button>
        <a href="{{ route('home') }}" class="btn btn-ghost !h-9 !px-3 !text-[12px]" target="_blank" rel="noopener">Site</a>
        <a href="{{ route('admin.excursions.create') }}" class="btn btn-clay !h-9 !px-3.5 !text-[12px]"><svg class="ic !w-3.5 !h-3.5"><use href="#i-plus"/></svg>Sortie</a>
      </div>
    </header>

    <main class="max-w-[1120px] mx-auto px-4 md:px-8 pt-[78px] lg:pt-8 pb-28 lg:pb-12">
      @if (session('status'))
        <div class="alert border-ok/30 bg-[#EFF6F2] text-ok mb-4 flex items-center gap-2.5" role="status">
          <svg class="ic !w-5 !h-5 shrink-0"><use href="#i-check"/></svg>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if (is_array(session('confirmation_action')))
        @php
          $confAction = session('confirmation_action');
          $estConfirmation = ($confAction['type'] ?? '') === 'confirmee';
          $emailNonConfigure = ! empty($confAction['email_non_configure']);
          $emailErreur = ! empty($confAction['email_erreur']);
        @endphp
        <div class="mb-5 rounded-[18px] border {{ $emailNonConfigure || $emailErreur ? 'border-clay/50 bg-[#FFFBF7]' : ($estConfirmation ? 'border-ok/35 bg-white' : 'border-coral/35 bg-white') }} p-4 shadow-[0_6px_20px_rgba(23,38,47,0.05)] flex flex-col md:flex-row md:items-center justify-between gap-3">
          <div class="min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <span class="text-[14px] font-bold text-ink">
                {{ $estConfirmation ? 'Prévenir '.$confAction['nom'].' de la confirmation' : 'Prévenir '.$confAction['nom'].' de l’annulation' }}
              </span>
              @if (! empty($confAction['email_envoye']) && ! empty($confAction['email']))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#EFF6F2] text-ok text-[11.5px] font-semibold">
                  <svg class="ic !w-3.5 !h-3.5"><use href="#i-check"/></svg>Email réellement envoyé ({{ $confAction['email'] }})
                </span>
              @elseif ($emailNonConfigure)
                <a href="{{ route('admin.parametres.edit') }}#smtp" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FEF3E6] text-clay text-[11.5px] font-semibold hover:underline">
                  <svg class="ic !w-3.5 !h-3.5"><use href="#i-info"/></svg>Email auto non configuré · Activer SMTP
                </a>
              @elseif ($emailErreur)
                <a href="{{ route('admin.parametres.edit') }}#smtp" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FDECEA] text-coral text-[11.5px] font-semibold hover:underline">
                  <svg class="ic !w-3.5 !h-3.5"><use href="#i-info"/></svg>Erreur serveur mail · Vérifier SMTP
                </a>
              @elseif (empty($confAction['email']))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-mist2 text-soft text-[11.5px] font-semibold">
                  Pas d’email renseigné
                </span>
              @endif
            </div>
            <p class="text-[12.5px] text-faint mt-1">
              @if ($emailNonConfigure || $emailErreur)
                Le voyageur n’a pas encore reçu d’email automatique. Envoyez-lui tout de suite le message prêt ci-contre via votre boîte mail ou WhatsApp.
              @else
                {{ $estConfirmation ? 'Le message WhatsApp de confirmation est déjà prêt avec tous les détails de la sortie.' : 'Un message WhatsApp poli est prêt à être envoyé au voyageur.' }}
              @endif
            </p>
          </div>
          <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if (! empty($confAction['mailto_url']) && empty($confAction['email_envoye']))
              <a href="{{ $confAction['mailto_url'] }}" class="btn btn-p btn-s">
                <svg class="ic"><use href="#i-mail"/></svg>Envoyer via ma boîte mail
              </a>
            @endif
            @if (! empty($confAction['whatsapp_url']))
              <a href="{{ $confAction['whatsapp_url'] }}" target="_blank" rel="noopener" class="btn btn-wa btn-s">
                <svg class="ic"><use href="#i-wa"/></svg>
                {{ $estConfirmation ? 'Envoyer sur WhatsApp' : 'Prévenir sur WhatsApp' }}
              </a>
            @endif
          </div>
        </div>
      @endif

      @if (session('error'))
        <div class="alert alert-error mb-5 flex items-center gap-2.5" role="alert">
          <svg class="ic !w-5 !h-5 shrink-0"><use href="#i-info"/></svg>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

<!-- Barre de navigation mobile admin -->
<nav id="adminTabbar" class="lg:hidden" aria-label="Navigation mobile administration">
  <a class="tab {{ $navActive === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
    <svg class="ic"><use href="#i-home"/></svg><span>Accueil</span>
  </a>
  <a class="tab {{ $navActive === 'excursions' ? 'active' : '' }}" href="{{ route('admin.excursions.index') }}">
    <svg class="ic"><use href="#i-compass"/></svg><span>Sorties</span>
  </a>
  <a class="tab {{ $navActive === 'reservations' ? 'active' : '' }}" href="{{ route('admin.reservations.index') }}">
    <span class="relative">
      <svg class="ic"><use href="#i-ticket"/></svg>
      <span class="admin-dot {{ $compteurBadge > 0 ? '' : 'hidden' }}" data-admin-badge>{{ $compteurBadge }}</span>
    </span>
    <span>Demandes</span>
  </a>
  <a class="tab {{ $navActive === 'galerie' ? 'active' : '' }}" href="{{ route('admin.galerie.index') }}">
    <svg class="ic"><use href="#i-photo"/></svg><span>Galerie</span>
  </a>
  <a class="tab {{ in_array($navActive, ['destinations', 'avis', 'parametres'], true) ? 'active' : '' }}" href="{{ route('admin.parametres.edit') }}">
    <svg class="ic"><use href="#i-user"/></svg><span>Plus</span>
  </a>
</nav>

<div id="toastHost" class="fixed z-[400] right-3.5 left-3.5 md:left-auto md:right-[22px] flex flex-col gap-2.5 md:max-w-[380px]" aria-live="polite"></div>
@include('partials.pwa-install', [
    'pwaAppName' => 'Baobab Admin',
    'pwaAppSubtitle' => 'Vos demandes, sorties et photos en 1 clic sur votre écran d’accueil',
    'pwaIsAdmin' => true,
])
</body>
</html>
