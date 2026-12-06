@php($pageActive = trim($__env->yieldContent('page')))
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#FBF9F5">
<title>@yield('title', 'Idy — Guide local au Sénégal')</title>
<meta name="description" content="@yield('description', 'Partez à la découverte du Sénégal avec Idy, votre guide local. Excursions à Gorée, au Lac Rose, au Saloum et ailleurs.')">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='32' fill='%23A9553B'/%3E%3Cpath d='M26 17h12v5h-3.5v20H38v5H26v-5h3.5V22H26z' fill='%23FBF9F5'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300..600&family=Newsreader:ital,opsz,wght@0,6..72,300..600;1,6..72,300..500&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@300..600&family=Newsreader:ital,opsz,wght@0,6..72,300..600;1,6..72,300..500&display=swap" rel="stylesheet"></noscript>
@vite(['resources/css/app.css'])
@stack('head')
</head>
<body class="{{ $pageActive === 'home' ? '' : 'page-interne' }}">

@include('partials.svg-sprite')

@include('partials.header', ['pageActive' => $pageActive])

@yield('content')

@include('partials.footer', ['pageActive' => $pageActive])
@include('partials.tabbar', ['pageActive' => $pageActive])

<div id="toastHost" class="fixed z-[400] right-3.5 left-3.5 md:left-auto md:right-[22px] flex flex-col gap-2.5 md:max-w-[380px]" aria-live="polite"></div>
@include('partials.info-modal')
<noscript><div class="fixed bottom-4 inset-x-4 z-[999] bg-white border border-sea p-3.5 text-sm">Activez JavaScript pour réserver et explorer les excursions.</div></noscript>

@stack('modals')

@if ($pageActive !== 'home')
  @include('partials.scripts.base')
@endif

@stack('scripts')
</body>
</html>
