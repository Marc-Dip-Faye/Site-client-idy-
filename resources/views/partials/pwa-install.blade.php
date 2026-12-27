@php
  $pwaAppName = $pwaAppName ?? 'Baobab Free Life Travel';
  $pwaAppSubtitle = $pwaAppSubtitle ?? __('Accès rapide et fluide depuis votre écran d’accueil');
  $pwaIsAdmin = $pwaIsAdmin ?? false;
@endphp
<!-- Bandeau discret d'installation PWA (affiché uniquement si installable) -->
<div id="pwaInstallBanner" class="pwa-banner hidden" role="region" aria-label="{{ __('Installer') }} {{ $pwaAppName }}">
  <div class="pwa-banner-inner">
    <span class="brand-mark !w-10 !h-10 !text-[21px] shrink-0 {{ $pwaIsAdmin ? '!bg-marine' : '' }}" aria-hidden="true">B</span>
    <div class="min-w-0 flex-1">
      <b class="block text-[13.5px] text-ink leading-tight">{{ __('Installer') }} {{ $pwaAppName }}</b>
      <small class="block text-[11.5px] text-soft mt-0.5 truncate">{{ $pwaAppSubtitle }}</small>
    </div>
    <button type="button" class="btn btn-clay !h-9 !px-3.5 !text-[12px] shrink-0" data-pwa-install>{{ __('Installer') }}</button>
    <button type="button" class="pwa-dismiss" id="pwaDismiss" aria-label="{{ __('Fermer') }}">
      <svg class="ic !w-4 !h-4"><use href="#i-x"/></svg>
    </button>
  </div>
</div>

<!-- Guide rapide d'installation pour iPhone / iPad (Safari iOS) -->
<div class="layer" id="iosInstallOverlay" role="dialog" aria-modal="true" aria-labelledby="iosInstallTitle" aria-hidden="true">
  <div class="scrim" data-close></div>
  <div class="sheet" tabindex="-1">
    <div class="sheet-handle" aria-hidden="true"></div>
    <button class="sheet-close" id="iosInstallClose" aria-label="{{ __('Fermer') }}"><svg class="ic"><use href="#i-x"/></svg></button>
    <div class="sm-body">
      <div class="flex items-center gap-3 mb-3">
        <span class="brand-mark !w-10 !h-10 !text-[21px] {{ $pwaIsAdmin ? '!bg-marine' : '' }}" aria-hidden="true">B</span>
        <div>
          <h3 id="iosInstallTitle" class="!mb-0 !text-[22px]">{{ __('Installer') }} {{ $pwaAppName }}</h3>
          <p class="text-[12.5px] text-faint">{{ __('Gratuit · accès direct depuis l’écran d’accueil iPhone / iPad') }}</p>
        </div>
      </div>
      <ol class="space-y-3 text-[14px] text-soft leading-relaxed mt-4">
        <li class="flex items-start gap-3 p-3 rounded-[14px] bg-mist border border-line">
          <span class="w-6 h-6 rounded-full bg-clay text-white text-[12px] font-bold grid place-items-center shrink-0">1</span>
          <span>{{ __('Touchez le bouton Partager (le carré avec une flèche vers le haut) dans la barre du navigateur Safari.') }}</span>
        </li>
        <li class="flex items-start gap-3 p-3 rounded-[14px] bg-mist border border-line">
          <span class="w-6 h-6 rounded-full bg-clay text-white text-[12px] font-bold grid place-items-center shrink-0">2</span>
          <span>{{ __('Faites défiler et touchez « Sur l’écran d’accueil », puis validez « Ajouter ».') }}</span>
        </li>
      </ol>
    </div>
  </div>
</div>
