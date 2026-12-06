@php($pageActive = $pageActive ?? '')
<footer data-nav="contact" class="pt-14 md:pt-16">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr]">
      <div>
        <a class="flex items-center gap-3" href="{{ route('home') }}">
          <span class="brand-mark" aria-hidden="true">I</span>
          <span class="brand-lockup"><span class="brand-name">Idy</span><small>Guide au Sénégal</small></span>
        </a>
        <p class="text-[13.5px] leading-relaxed mt-5 max-w-[38ch]">Je suis Idy, guide local. Je vous accompagne à la découverte du Sénégal, simplement et à votre rythme.</p>
        <a class="btn btn-white btn-s mt-5" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg>Parlons de votre voyage</a>
      </div>

      <div class="foot-col">
        <h4>Découvrir</h4>
        <ul>
          <li><a href="{{ route('excursions.index') }}">Toutes les excursions</a></li>
          <li><a href="{{ route('excursions.index') }}">Destinations</a></li>
          <li><a href="{{ route('organisation') }}">Rencontrer Idy</a></li>
          <li><a href="{{ route('avis') }}">Avis voyageurs</a></li>
          <li><a href="{{ route('reservations.create') }}">Faire une demande de sortie</a></li>
        </ul>
      </div>

      <div class="foot-col">
        <h4>Préparer votre sortie</h4>
        <ul>
          <li><a href="{{ route('reservations.create') }}">Faire une demande de sortie</a></li>
          <li><a href="{{ route('organisation') }}">Comment ça se passe</a></li>
          <li><a href="{{ route('contact') }}">Poser une question</a></li>
          <li><span class="text-[13px] opacity-70">Réponse sous 24 h ouvrées</span></li>
        </ul>
      </div>
    </div>

    <div class="mt-12 py-6 border-t flex flex-col md:flex-row items-start md:items-center justify-between gap-3 md:gap-6 flex-wrap text-[12px]" style="border-color:rgba(251,249,245,.12);padding-bottom:calc(88px + env(safe-area-inset-bottom))">
      <span class="opacity-60">© <span id="yearNow">2026</span> Idy — Guide local au Sénégal.</span>
      <span class="legal flex gap-5"><button type="button" data-info="cgv">Conditions de vente</button><button type="button" data-info="privacy">Confidentialité</button></span>
    </div>
  </div>
</footer>
