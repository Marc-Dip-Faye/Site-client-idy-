@php($pageActive = $pageActive ?? '')
<header id="topbar">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12 h-full flex items-center gap-4 md:gap-10">
    <a class="flex items-center gap-2.5 md:gap-3 shrink-0" href="{{ route('home') }}" aria-label="Idy, guide au Sénégal — Accueil">
      <span class="brand-mark" aria-hidden="true">I</span>
      <span class="brand-lockup"><span class="brand-name">Idy</span><small>Guide au Sénégal</small></span>
    </a>

    <nav class="mainnav hidden lg:flex items-center gap-7 mx-auto" aria-label="Navigation principale">
      <a href="{{ route('home') }}" class="{{ $pageActive === 'home' ? 'active' : '' }}" @if ($pageActive === 'home') aria-current="page" @endif>Accueil</a>
      <a href="{{ route('excursions.index') }}" class="{{ in_array($pageActive, ['excursions', 'excursion'], true) ? 'active' : '' }}" @if (in_array($pageActive, ['excursions', 'excursion'], true)) aria-current="page" @endif>Excursions</a>
      <a href="{{ route('galerie') }}" class="{{ $pageActive === 'galerie' ? 'active' : '' }}" @if ($pageActive === 'galerie') aria-current="page" @endif>Galerie</a>
      <a href="{{ route('organisation') }}" class="{{ $pageActive === 'organisation' ? 'active' : '' }}" @if ($pageActive === 'organisation') aria-current="page" @endif>Le guide</a>
      <a href="{{ route('avis') }}" class="{{ $pageActive === 'avis' ? 'active' : '' }}" @if ($pageActive === 'avis') aria-current="page" @endif>Avis</a>
      <a href="{{ route('contact') }}" class="{{ $pageActive === 'contact' ? 'active' : '' }}" @if ($pageActive === 'contact') aria-current="page" @endif>Contact</a>
    </nav>

    <div class="bar-actions flex items-center gap-2 ml-auto">
      @if ($pageActive !== 'reservation')
        <a class="btn btn-p btn-s {{ $pageActive === 'excursion' ? 'hidden md:inline-flex' : '' }}" id="navBookBtn" href="{{ route('reservations.create') }}"><svg class="ic"><use href="#i-send"/></svg><span class="hidden sm:inline">Demander une sortie</span><span class="sm:hidden">Demander</span></a>
      @endif
    </div>
  </div>
</header>
