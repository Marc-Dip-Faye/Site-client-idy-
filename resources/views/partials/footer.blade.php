@php
    $pageActive = $pageActive ?? '';
    $agenceFooter = \App\Models\Parametre::agence();
    $marqueFooter = $agenceFooter['nom'] ?? 'Baobab Free Life Travel';
    $marqueFooterInitiale = mb_strtoupper(mb_substr($marqueFooter, 0, 1)) ?: 'B';
    $waFooter = preg_replace('/\D/', '', (string) ($agenceFooter['whatsapp'] ?? ''));
    $telFooter = preg_replace('/\D/', '', (string) ($agenceFooter['telephone'] ?? $agenceFooter['whatsapp'] ?? ''));
    $telFooterAffiche = $agenceFooter['telephone'] ?? $agenceFooter['whatsapp'] ?? null;
    $emailFooter = $agenceFooter['email'] ?? null;
    $localeFooter = app()->getLocale();
    $redirectFooter = request()->getRequestUri();
@endphp
<footer data-nav="contact" class="pt-14 md:pt-16">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr]">
      <div>
        <a class="flex items-center gap-3" href="{{ route('home') }}">
          <span class="brand-mark shrink-0" aria-hidden="true">{{ $marqueFooterInitiale }}</span>
          <span class="brand-lockup"><span class="brand-name">{{ $marqueFooter }}</span><small>{{ __('Guide officiel · Idrisse') }}</small></span>
        </a>
        <p class="text-[13.5px] leading-relaxed mt-5 max-w-[40ch]">{{ __('Avec :marque, Idrisse vous accueille et vous accompagne à la découverte du Sénégal, simplement et à votre rythme.', ['marque' => $marqueFooter]) }}</p>
        <div class="flex flex-wrap gap-2.5 mt-5">
          @if ($waFooter)
            <a class="btn btn-wa btn-s" href="https://wa.me/{{ $waFooter }}?text={{ rawurlencode(__('Bonjour Idrisse (Baobab Free Life Travel), je souhaite des informations sur vos excursions au Sénégal.')) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>{{ __('Contacter via WhatsApp') }}</a>
          @else
            <a class="btn btn-white btn-s" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg>{{ __('Parlons de votre voyage') }}</a>
          @endif
          <button type="button" class="btn btn-s !bg-white/10 !text-mist !border !border-white/18 hover:!bg-white/20 hidden" data-pwa-install data-pwa-footer-btn>
            <svg class="ic"><use href="#i-plus"/></svg>{{ __('Installer l’application') }}
          </button>
        </div>
      </div>

      <div class="foot-col">
        <h4>{{ __('Découvrir') }}</h4>
        <ul>
          <li><a href="{{ route('excursions.index') }}">{{ __('Toutes les excursions') }}</a></li>
          <li><a href="{{ route('galerie') }}">{{ __('Galerie photos') }}</a></li>
          <li><a href="{{ route('organisation') }}">{{ __('Rencontrer Idrisse') }}</a></li>
          <li><a href="{{ route('avis') }}">{{ __('Avis voyageurs') }}</a></li>
        </ul>
      </div>

      <div class="foot-col">
        <h4>{{ __('Contacter Idrisse') }}</h4>
        <ul>
          <li><a href="{{ route('reservations.create') }}">{{ __('Faire une demande de sortie') }}</a></li>
          @if ($telFooter)
            <li><a href="tel:+{{ $telFooter }}">{{ $telFooterAffiche }}</a></li>
          @endif
          @if (filled($emailFooter))
            <li><a href="mailto:{{ $emailFooter }}">{{ $emailFooter }}</a></li>
          @endif
          <li><span class="text-[13px] opacity-70">{{ __('Réponse sous 24 h ouvrées') }}</span></li>
        </ul>
      </div>
    </div>

    <!-- Sélecteur de langue discret dans le pied de page -->
    <div class="mt-9 pt-6 border-t border-white/10 flex flex-wrap items-center gap-2 text-[12px]">
      <span class="inline-flex items-center gap-1.5 opacity-65 mr-1">
        <svg class="ic !w-3.5 !h-3.5"><use href="#i-globe"/></svg>{{ __('Langue') }} :
      </span>
      @foreach (\App\Support\Langue::SUPPORTEES as $code => $meta)
        <a
          href="{{ route('locale.switch', ['locale' => $code, 'redirect' => $redirectFooter]) }}"
          class="px-2.5 py-1 rounded-full transition {{ $localeFooter === $code ? 'bg-white/18 text-mist font-semibold' : 'text-mist/65 hover:text-mist hover:bg-white/10' }}"
          data-no-prefetch
          hreflang="{{ $code }}">
          {{ $meta['nom'] }}
        </a>
      @endforeach
    </div>

    <div class="foot-bottom mt-6 py-6 border-t flex flex-col md:flex-row items-start md:items-center justify-between gap-3 md:gap-6 flex-wrap text-[12px]">
      <span class="opacity-60">© {{ now()->year }} {{ $marqueFooter }} — {{ __('Guide officiel : Idrisse.') }}</span>
      <span class="legal flex flex-wrap gap-5"><button type="button" data-info="cgv">{{ __('Conditions de réservation') }}</button><button type="button" data-info="privacy">{{ __('Confidentialité') }}</button><a href="{{ route('admin.dashboard') }}" class="text-[12.5px] opacity-60 hover:opacity-100">{{ __('Espace guide') }}</a></span>
    </div>
  </div>
</footer>
