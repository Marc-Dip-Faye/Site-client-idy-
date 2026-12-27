@php
  $pageActive = trim($__env->yieldContent('page'));
  $localeActive = app()->getLocale();
  $i18nJs = [
      'locale' => $localeActive,
      'info' => [
          'cgv' => [
              'title' => __('Conditions de réservation'),
              'body' => '<p><b>'.__('Votre demande.').'</b> '.__('Après l’envoi, Idrisse (Baobab Free Life Travel) vérifie la disponibilité et vous recontacte sous 24 h ouvrées pour confirmer le rendez-vous et le tarif.').'</p><p><b>'.__('Prestations et modalités.').'</b> '.__('Les éléments compris sont listés sur chaque fiche. Idrisse vous communique les modalités et éventuels frais avant toute confirmation.').'</p><p><b>'.__('Changement de programme.').'</b> '.__('En cas de météo défavorable ou d’imprévu, Idrisse vous contacte pour convenir ensemble d’un report ou d’une autre solution.').'</p>',
          ],
          'privacy' => [
              'title' => __('Politique de confidentialité'),
              'body' => '<p><b>'.__('Les informations demandées.').'</b> '.__('Les coordonnées et détails de sortie sont utilisés uniquement pour répondre à votre demande et préparer votre excursion.').'</p><p><b>'.__('Pas de revente.').'</b> '.__('Vos informations ne sont pas utilisées à des fins publicitaires ni transmises à des tiers.').'</p><p><b>'.__('Une question sur vos données ?').'</b> '.__('Contactez Idrisse (Baobab Free Life Travel) depuis la page Contact pour demander leur consultation ou leur suppression.').'</p>',
          ],
      ],
      'excursion_singular' => __('excursion'),
      'excursion_plural' => __('excursions'),
      'sorties_sur_mesure' => __('Sorties sur mesure'),
      'fav_added' => __('Ajouté à vos favoris.'),
      'fav_removed' => __('Retiré de vos favoris.'),
      'copy_ok' => __('Référence copiée : :ref'),
      'share_copied' => __('Lien copié dans le presse-papiers.'),
      'contact_subject_default' => __('Message depuis Baobab Free Life Travel'),
      'contact_wa_hello' => __('Bonjour Idrisse (Baobab Free Life Travel), je m’appelle :nom.'),
      'contact_email_label' => __('Email'),
      'contact_subject_label' => __('Sujet'),
      'contact_wa_toast' => __('Votre message est prêt à être envoyé à Idrisse sur WhatsApp.'),
      'contact_mail_toast' => __('Votre messagerie s’ouvre avec le message prêt à envoyer.'),
      'contact_ready' => __('Message prêt'),
      'pwa_installed' => __('Baobab Free Life Travel est installé sur votre appareil !'),
      'voyageur_singular' => __('voyageur'),
      'voyageur_plural' => __('voyageurs'),
      'mercredi_seulement' => __('Le marché de Ngueniène n’a lieu que le mercredi.'),
      'mercredi_prochain' => __('Mercredi prochain'),
      'mercredi_court' => __('Mer.'),
      'choose_excursion' => __('Choisissez une sortie'),
      'group_max' => __('Groupe'),
  ];
@endphp
<!DOCTYPE html>
<html lang="{{ $localeActive }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0C1F26">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Baobab Travel">
<title>@yield('title', __('Baobab Free Life Travel — Excursions au Sénégal avec Idrisse'))</title>
<meta name="description" content="@yield('description', __('Découvrez le Sénégal avec Baobab Free Life Travel et Idrisse, votre guide officiel : accueils et excursions à Gorée, au Lac Rose, au Saloum et ailleurs.'))">
<link rel="manifest" href="/manifest.webmanifest?v=baobab2">
<link rel="icon" type="image/svg+xml" href="/icon.svg?v=baobab2">
<link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192.png?v=baobab2">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=baobab2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://commons.wikimedia.org" crossorigin>
<link rel="preconnect" href="https://upload.wikimedia.org" crossorigin>
<link rel="preconnect" href="https://images.unsplash.com" crossorigin>
<link rel="preconnect" href="https://images.pexels.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap" rel="stylesheet"></noscript>
<script>window.__I18N = @json($i18nJs);</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')
</head>
<body class="{{ $pageActive === 'home' ? 'page-home' : 'page-interne' }} {{ $pageActive === 'excursion' ? 'has-sticky-cta' : '' }}">

<a class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[500] focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-ink focus:shadow" href="#main">{{ __('Aller au contenu principal') }}</a>

@include('partials.svg-sprite')

@include('partials.header', ['pageActive' => $pageActive])

@yield('content')

@include('partials.footer', ['pageActive' => $pageActive])
@if ($pageActive !== 'excursion')
  @include('partials.tabbar', ['pageActive' => $pageActive])
@endif

<div id="toastHost" class="fixed z-[400] right-3.5 left-3.5 md:left-auto md:right-[22px] flex flex-col gap-2.5 md:max-w-[380px]" aria-live="polite"></div>
@include('partials.info-modal')
@include('partials.pwa-install')

@stack('modals')
@stack('scripts')
</body>
</html>
