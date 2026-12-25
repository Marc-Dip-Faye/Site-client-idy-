@php
    $pageActive = $pageActive ?? '';
    $agenceFooter = \App\Models\Parametre::agence();
    $waFooter = preg_replace('/\D/', '', (string) ($agenceFooter['whatsapp'] ?? ''));
    $telFooter = preg_replace('/\D/', '', (string) ($agenceFooter['telephone'] ?? $agenceFooter['whatsapp'] ?? ''));
    $telFooterAffiche = $agenceFooter['telephone'] ?? $agenceFooter['whatsapp'] ?? null;
    $emailFooter = $agenceFooter['email'] ?? null;
@endphp
<footer data-nav="contact" class="pt-14 md:pt-16">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr]">
      <div>
        <a class="flex items-center gap-3" href="{{ route('home') }}">
          <span class="brand-mark" aria-hidden="true">I</span>
          <span class="brand-lockup"><span class="brand-name">Idy</span><small>Guide au Sénégal</small></span>
        </a>
        <p class="text-[13.5px] leading-relaxed mt-5 max-w-[38ch]">Je suis Idy, guide local. Je vous accompagne à la découverte du Sénégal, simplement et à votre rythme.</p>
        <div class="flex flex-wrap gap-2.5 mt-5">
          @if ($waFooter)
            <a class="btn btn-wa btn-s" href="https://wa.me/{{ $waFooter }}?text={{ rawurlencode('Bonjour Idy, je souhaite des informations sur vos excursions au Sénégal.') }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Contacter via WhatsApp</a>
          @else
            <a class="btn btn-white btn-s" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg>Parlons de votre voyage</a>
          @endif
          <button type="button" class="btn btn-s !bg-white/10 !text-mist !border !border-white/18 hover:!bg-white/20 hidden" data-pwa-install data-pwa-footer-btn>
            <svg class="ic"><use href="#i-plus"/></svg>Installer l’application
          </button>
        </div>
      </div>

      <div class="foot-col">
        <h4>Découvrir</h4>
        <ul>
          <li><a href="{{ route('excursions.index') }}">Toutes les excursions</a></li>
          <li><a href="{{ route('galerie') }}">Galerie photos</a></li>
          <li><a href="{{ route('organisation') }}">Rencontrer Idy</a></li>
          <li><a href="{{ route('avis') }}">Avis voyageurs</a></li>
        </ul>
      </div>

      <div class="foot-col">
        <h4>Contacter Idy</h4>
        <ul>
          <li><a href="{{ route('reservations.create') }}">Faire une demande de sortie</a></li>
          @if ($telFooter)
            <li><a href="tel:+{{ $telFooter }}">{{ $telFooterAffiche }}</a></li>
          @endif
          @if (filled($emailFooter))
            <li><a href="mailto:{{ $emailFooter }}">{{ $emailFooter }}</a></li>
          @endif
          <li><span class="text-[13px] opacity-70">Réponse sous 24 h ouvrées</span></li>
        </ul>
      </div>
    </div>

    <div class="foot-bottom mt-10 py-6 border-t flex flex-col md:flex-row items-start md:items-center justify-between gap-3 md:gap-6 flex-wrap text-[12px]">
      <span class="opacity-60">© {{ now()->year }} Idy — Guide local au Sénégal.</span>
      <span class="legal flex flex-wrap gap-5"><button type="button" data-info="cgv">Conditions de réservation</button><button type="button" data-info="privacy">Confidentialité</button><a href="{{ route('admin.dashboard') }}" class="text-[12.5px] opacity-60 hover:opacity-100">Espace guide</a></span>
    </div>
  </div>
</footer>
