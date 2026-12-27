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
<title>Connexion — Baobab Free Life Travel</title>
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
<body class="text-ink font-sans antialiased" data-pwa-scope="admin">

@include('partials.svg-sprite')

<div class="admin-login-split">
  <!-- Panneau éditorial gauche (desktop) -->
  <aside class="admin-login-visual hidden lg:flex flex-col justify-between p-12 xl:p-16">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 w-fit">
      <span class="brand-mark !w-11 !h-11 !text-[24px] shadow-[0_8px_24px_rgba(0,0,0,0.3)] shrink-0">B</span>
      <span class="brand-lockup">
        <span class="brand-name !text-mist !text-[20px]">Baobab Free Life Travel</span>
        <small class="!text-white/60">Guide officiel · Idrisse</small>
      </span>
    </a>

    <div class="max-w-[440px]">
      <span class="admin-hero-pill mb-5">
        <span class="w-2 h-2 rounded-full bg-[#68D391]"></span>
        Studio d’administration
      </span>
      <h2 class="font-serif text-[clamp(34px,3.6vw,48px)] leading-[1.06] tracking-[-.02em] text-mist font-normal">
        Pilotez vos sorties, vos lieux et vos voyageurs en toute sérénité.
      </h2>
      <p class="text-[15px] leading-relaxed text-white/70 mt-4">
        Confirmez les demandes sur WhatsApp en un clic, enrichissez votre galerie photo et mettez à jour vos circuits en temps réel depuis votre téléphone ou votre ordinateur.
      </p>

      <div class="grid grid-cols-3 gap-3 mt-8 pt-7 border-t border-white/12">
        <div>
          <b class="font-serif text-[26px] text-mist block leading-none">1 clic</b>
          <small class="text-[12px] text-white/60 mt-1 block">Confirmation WhatsApp</small>
        </div>
        <div>
          <b class="font-serif text-[26px] text-mist block leading-none">Direct</b>
          <small class="text-[12px] text-white/60 mt-1 block">Alertes demandes</small>
        </div>
        <div>
          <b class="font-serif text-[26px] text-mist block leading-none">Mobile</b>
          <small class="text-[12px] text-white/60 mt-1 block">Pensé terrain</small>
        </div>
      </div>
    </div>

    <p class="text-[12.5px] text-white/45">© {{ date('Y') }} Baobab Free Life Travel · Espace privé d’Idrisse</p>
  </aside>

  <!-- Formulaire de connexion -->
  <main class="flex items-center justify-center p-5 sm:p-8 lg:p-12">
    <div class="w-full max-w-[430px]">
      <div class="text-center lg:text-left mb-7">
        <div class="lg:hidden mb-5">
          <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
            <span class="brand-mark !w-11 !h-11 !text-[24px] shrink-0">B</span>
            <span class="brand-lockup text-left">
              <span class="brand-name !text-[18px]">Baobab Free Life Travel</span>
              <small>Espace admin · Idrisse</small>
            </span>
          </a>
        </div>
        <p class="eyebrow">Accès privé</p>
        <h1 class="display text-[clamp(28px,5vw,36px)] mt-1">Connexion à votre espace</h1>
        <p class="text-[14px] text-soft mt-1.5">Retrouvez vos demandes, excursions, lieux et photos.</p>
      </div>

      <div class="admin-card p-6 sm:p-7">
        @if (session('status'))
          <div class="alert border-ok/30 bg-[#EFF6F2] text-ok mb-4">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-error mb-4" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
          @csrf
          <div class="field">
            <label for="email">Adresse email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="idy@gmail.com" required autofocus>
          </div>
          <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="••••••••" required>
          </div>
          <label class="flex items-center gap-2.5 text-[13.5px] text-soft mb-5 cursor-pointer select-none">
            <input type="checkbox" name="remember" value="1" checked class="w-4 h-4 accent-clay rounded">
            <span>Rester connecté sur cet appareil</span>
          </label>
          <button type="submit" class="btn btn-clay w-full"><svg class="ic"><use href="#i-arrow"/></svg>Se connecter</button>
        </form>
      </div>

      <div class="flex flex-wrap items-center justify-center lg:justify-between gap-3 mt-5">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-sea hover:text-clay">← Retourner sur le site public</a>
        <button type="button" class="btn btn-ghost !h-8 !px-3 !text-[12px] hidden" data-pwa-install data-pwa-footer-btn>
          <svg class="ic !w-3.5 !h-3.5"><use href="#i-plus"/></svg>Installer l’app Admin
        </button>
      </div>
    </div>
  </main>
</div>

<div id="toastHost" class="fixed z-[400] right-3.5 left-3.5 md:left-auto md:right-[22px] flex flex-col gap-2.5 md:max-w-[380px]" aria-live="polite"></div>
@include('partials.pwa-install', [
    'pwaAppName' => 'Baobab Admin',
    'pwaAppSubtitle' => 'Vos demandes, sorties et photos en 1 clic sur votre écran d’accueil',
    'pwaIsAdmin' => true,
])
</body>
</html>
