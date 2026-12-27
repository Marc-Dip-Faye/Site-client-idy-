@php
    $pageActive = $pageActive ?? '';
    $agenceHeader = \App\Models\Parametre::agence();
    $marqueNom = $agenceHeader['nom'] ?? 'Baobab Free Life Travel';
    $marqueInitiale = mb_strtoupper(mb_substr($marqueNom, 0, 1)) ?: 'B';
    $localeActuelle = app()->getLocale();
    $langueCourante = \App\Support\Langue::courante();
    $langueAuto = \App\Support\Langue::estAutomatique(request());
    $redirectActuel = request()->getRequestUri();
@endphp
<header id="topbar">
  <div class="max-w-site mx-auto px-3.5 md:px-10 lg:px-12 h-full flex items-center gap-2.5 md:gap-5 lg:gap-7">
    <a class="flex items-center gap-2 md:gap-3 shrink-0 min-w-0" href="{{ route('home') }}" aria-label="{{ $marqueNom }} — {{ __('Accueil') }}">
      <span class="brand-mark shrink-0" aria-hidden="true">{{ $marqueInitiale }}</span>
      <span class="brand-lockup min-w-0"><span class="brand-name">{{ $marqueNom }}</span><small>{{ __('Avec Idrisse · Sénégal') }}</small></span>
    </a>

    <nav class="mainnav hidden lg:flex items-center gap-5 xl:gap-6 mx-auto" aria-label="{{ __('Navigation principale') }}">
      <a href="{{ route('home') }}" class="{{ $pageActive === 'home' ? 'active' : '' }}" @if ($pageActive === 'home') aria-current="page" @endif>{{ __('Accueil') }}</a>
      <a href="{{ route('excursions.index') }}" class="{{ in_array($pageActive, ['excursions', 'excursion'], true) ? 'active' : '' }}" @if (in_array($pageActive, ['excursions', 'excursion'], true)) aria-current="page" @endif>{{ __('Excursions') }}</a>
      <a href="{{ route('galerie') }}" class="{{ $pageActive === 'galerie' ? 'active' : '' }}" @if ($pageActive === 'galerie') aria-current="page" @endif>{{ __('Galerie') }}</a>
      <a href="{{ route('organisation') }}" class="{{ $pageActive === 'organisation' ? 'active' : '' }}" @if ($pageActive === 'organisation') aria-current="page" @endif>{{ __('Le guide') }}</a>
      <a href="{{ route('avis') }}" class="{{ $pageActive === 'avis' ? 'active' : '' }}" @if ($pageActive === 'avis') aria-current="page" @endif>{{ __('Avis') }}</a>
      <a href="{{ route('contact') }}" class="{{ $pageActive === 'contact' ? 'active' : '' }}" @if ($pageActive === 'contact') aria-current="page" @endif>{{ __('Contact') }}</a>
    </nav>

    <div class="bar-actions flex items-center gap-2 ml-auto shrink-0">
      <div class="lang-switcher" data-lang-switcher>
        <button type="button" class="lang-trigger" data-lang-toggle aria-haspopup="menu" aria-expanded="false" aria-label="{{ __('Choisir la langue') }} ({{ $langueCourante['nom'] }})">
          <svg class="ic !w-3.5 !h-3.5 text-clay"><use href="#i-globe"/></svg>
          <span>{{ $langueCourante['code'] }}</span>
          <svg class="ic !w-3 !h-3 opacity-60 lang-chev"><use href="#i-chev"/></svg>
        </button>
        <div class="lang-menu hidden" role="menu" data-lang-menu>
          <p class="lang-menu-head">
            <span>{{ __('Langue du site') }}</span>
            @if ($langueAuto)
              <em>{{ __('Auto') }}</em>
            @endif
          </p>
          @foreach (\App\Support\Langue::SUPPORTEES as $code => $meta)
            <a
              href="{{ route('locale.switch', ['locale' => $code, 'redirect' => $redirectActuel]) }}"
              class="lang-option {{ $localeActuelle === $code ? 'active' : '' }}"
              role="menuitem"
              data-no-prefetch
              hreflang="{{ $code }}">
              <span class="lang-code">{{ $meta['code'] }}</span>
              <span class="flex-1">{{ $meta['nom'] }}</span>
              @if ($localeActuelle === $code)
                <svg class="ic !w-3.5 !h-3.5 text-clay"><use href="#i-check"/></svg>
              @endif
            </a>
          @endforeach
          <div class="lang-divider"></div>
          <a
            href="{{ route('locale.switch', ['locale' => 'auto', 'redirect' => $redirectActuel]) }}"
            class="lang-option lang-option-auto {{ $langueAuto ? 'active' : '' }}"
            role="menuitem"
            data-no-prefetch>
            <svg class="ic !w-3.5 !h-3.5"><use href="#i-globe"/></svg>
            <span class="flex-1">{{ __('Automatique (navigateur)') }}</span>
            @if ($langueAuto)
              <svg class="ic !w-3.5 !h-3.5 text-clay"><use href="#i-check"/></svg>
            @endif
          </a>
        </div>
      </div>

      @if ($pageActive !== 'reservation')
        <a class="btn btn-p btn-s hidden sm:inline-flex" id="navBookBtn" href="{{ route('reservations.create') }}"><svg class="ic"><use href="#i-send"/></svg><span>{{ __('Demander une sortie') }}</span></a>
      @endif
    </div>
  </div>
</header>
