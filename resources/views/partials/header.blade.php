@php($pageActive = $pageActive ?? '')
<header id="topbar">
  <div class="max-w-site mx-auto px-5 md:px-12 h-full flex items-center gap-6 md:gap-10">
    <a class="flex items-center gap-3 shrink-0" href="{{ route('home') }}" aria-label="Idy, guide au Sénégal — Accueil">
      <span class="brand-mark" aria-hidden="true">I</span>
      <span class="brand-lockup"><span class="brand-name">Idy</span><small>Guide au Sénégal</small></span>
    </a>

    <nav class="mainnav hidden lg:flex items-center gap-7 mx-auto" aria-label="Navigation principale">
      <a href="{{ route('home') }}" class="{{ $pageActive === 'home' ? 'active' : '' }}" @if ($pageActive === 'home') aria-current="page" @endif>Accueil</a>
      <a href="{{ route('excursions.index') }}" class="{{ $pageActive === 'excursions' ? 'active' : '' }}" @if ($pageActive === 'excursions') aria-current="page" @endif>Excursions</a>
      <a href="{{ route('organisation') }}" class="{{ $pageActive === 'organisation' ? 'active' : '' }}" @if ($pageActive === 'organisation') aria-current="page" @endif>Le guide</a>
      <a href="{{ route('avis') }}" class="{{ $pageActive === 'avis' ? 'active' : '' }}" @if ($pageActive === 'avis') aria-current="page" @endif>Avis</a>
      <a href="{{ route('contact') }}" class="{{ $pageActive === 'contact' ? 'active' : '' }}" @if ($pageActive === 'contact') aria-current="page" @endif>Contact</a>
    </nav>

    <div class="bar-actions flex items-center gap-3 ml-auto">
      <a class="btn btn-p btn-s" id="navBookBtn" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg>Parler à Idy</a>
    </div>
  </div>
</header>
