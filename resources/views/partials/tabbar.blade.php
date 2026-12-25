@php($pageActive = $pageActive ?? '')
<nav id="tabbar" aria-label="Navigation mobile">
  <a class="tab {{ $pageActive === 'home' ? 'active' : '' }}" href="{{ route('home') }}" @if ($pageActive === 'home') aria-current="page" @endif>
    <svg class="ic"><use href="#i-home"/></svg>
    <span>Accueil</span>
  </a>
  <a class="tab {{ in_array($pageActive, ['excursions', 'excursion'], true) ? 'active' : '' }}" href="{{ route('excursions.index') }}" @if (in_array($pageActive, ['excursions', 'excursion'], true)) aria-current="page" @endif>
    <svg class="ic"><use href="#i-compass"/></svg>
    <span>Explorer</span>
  </a>
  <a class="tab tab-cta {{ $pageActive === 'reservation' ? 'active' : '' }}" href="{{ route('reservations.create') }}" @if ($pageActive === 'reservation') aria-current="page" @endif>
    <span class="tab-cta-pill"><svg class="ic"><use href="#i-calplus"/></svg></span>
    <span>Demander</span>
  </a>
  <a class="tab {{ $pageActive === 'galerie' ? 'active' : '' }}" href="{{ route('galerie') }}" @if ($pageActive === 'galerie') aria-current="page" @endif>
    <svg class="ic"><use href="#i-photo"/></svg>
    <span>Galerie</span>
  </a>
  <a class="tab {{ $pageActive === 'contact' ? 'active' : '' }}" href="{{ route('contact') }}" @if ($pageActive === 'contact') aria-current="page" @endif>
    <svg class="ic"><use href="#i-wa"/></svg>
    <span>Contact</span>
  </a>
</nav>
