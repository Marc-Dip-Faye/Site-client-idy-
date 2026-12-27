@php
  $pageActive = trim($__env->yieldContent('page'));
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0C1F26">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Idy Sénégal">
<title>@yield('title', 'Idy — Guide local au Sénégal')</title>
<meta name="description" content="@yield('description', 'Partez à la découverte du Sénégal avec Idy, votre guide local. Excursions à Gorée, au Lac Rose, au Saloum et ailleurs.')">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="icon" type="image/svg+xml" href="/icon.svg">
<link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://commons.wikimedia.org" crossorigin>
<link rel="preconnect" href="https://upload.wikimedia.org" crossorigin>
<link rel="preconnect" href="https://images.unsplash.com" crossorigin>
<link rel="preconnect" href="https://images.pexels.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap" rel="stylesheet"></noscript>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')
</head>
<body class="{{ $pageActive === 'home' ? 'page-home' : 'page-interne' }} {{ $pageActive === 'excursion' ? 'has-sticky-cta' : '' }}">

<a class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[500] focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-ink focus:shadow" href="#main">Aller au contenu principal</a>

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
