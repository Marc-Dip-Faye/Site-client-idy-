@php($pageActive = $pageActive ?? '')
<nav id="tabbar" aria-label="Navigation mobile">
  <a class="tab {{ $pageActive === 'home' ? 'active' : '' }}" href="{{ route('home') }}" @if ($pageActive === 'home') aria-current="page" @endif><svg class="ic"><use href="#i-home"/></svg><span>Accueil</span></a>
  <a class="tab {{ in_array($pageActive, ['excursions', 'excursion'], true) ? 'active' : '' }}" href="{{ route('excursions.index') }}" @if (in_array($pageActive, ['excursions', 'excursion'], true)) aria-current="page" @endif><svg class="ic"><use href="#i-compass"/></svg><span>Excursions</span></a>
  <a class="tab {{ $pageActive === 'organisation' ? 'active' : '' }}" href="{{ route('organisation') }}" @if ($pageActive === 'organisation') aria-current="page" @endif><svg class="ic"><use href="#i-user"/></svg><span>Guide</span></a>
  <a class="tab {{ $pageActive === 'avis' ? 'active' : '' }}" href="{{ route('avis') }}" @if ($pageActive === 'avis') aria-current="page" @endif><svg class="ic"><use href="#i-star"/></svg><span>Avis</span></a>
  <a class="tab {{ $pageActive === 'contact' ? 'active' : '' }}" href="{{ route('contact') }}" @if ($pageActive === 'contact') aria-current="page" @endif><svg class="ic"><use href="#i-mail"/></svg><span>Contact</span></a>
</nav>
