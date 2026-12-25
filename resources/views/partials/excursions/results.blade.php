<div id="resultats" aria-busy="false">
  <div class="flex flex-wrap items-center gap-x-2 gap-y-2 mt-3">
    <p id="resultCount" class="text-[12.5px] text-faint font-medium">
      {{ $excursions->total() }} excursion{{ $excursions->total() > 1 ? 's' : '' }}
      @if ($filtres->q !== null)
        pour « {{ $filtres->q }} »
      @endif
    </p>
    @if ($filtres->aDesFiltres())
      <div class="flex flex-wrap items-center gap-1.5 md:ml-auto">
        @if ($filtres->region !== null)
          <button class="chip chip-x" type="button" data-effacer="region" aria-label="Retirer le filtre région {{ $filtres->region }}">{{ $filtres->region }}<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->categorie !== null)
          <button class="chip chip-x" type="button" data-effacer="categorie" aria-label="Retirer le filtre catégorie {{ $filtres->categorie->nomCourt() }}">{{ $filtres->categorie->nomCourt() }}<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->duree !== null)
          <button class="chip chip-x" type="button" data-effacer="duree" aria-label="Retirer le filtre durée {{ $filtres->duree->label() }}">{{ $filtres->duree->label() }}<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->q !== null)
          <button class="chip chip-x" type="button" data-effacer="q" aria-label="Effacer la recherche">« {{ $filtres->q }} »<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->favoris !== null)
          <button class="chip chip-x chip-fav" type="button" data-effacer="favoris"><svg class="ic"><use href="#i-heart"/></svg>Favoris<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        <button class="text-[12px] font-semibold text-clay hover:text-ink px-1.5" type="button" data-reinitialiser>Tout effacer</button>
      </div>
    @endif
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5 mt-4 md:mt-5" id="xGrid">
    @forelse ($excursions as $excursion)
      @include('partials.excursions.card', ['excursion' => $excursion, 'index' => $loop->index])
    @empty
      <div class="empty">
        <svg class="ic"><use href="#i-compass"/></svg>
        @if (! $filtres->aDesFiltres())
          <h3>De nouvelles excursions arrivent bientôt</h3>
          <p>Idy prépare ses prochaines sorties. Écrivez-lui directement pour organiser une excursion sur mesure au Sénégal.</p>
          <a class="btn btn-clay btn-s" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg>Contacter Idy</a>
        @else
          <h3>Aucune excursion trouvée</h3>
          <p>
            @if ($filtres->favoris !== null)
              Votre carnet de favoris est vide pour l’instant. Touchez le cœur d’une sortie pour la garder sous la main.
            @else
              Aucune sortie ne correspond à ces critères. Essayez un autre mot-clé ou réinitialisez vos filtres.
            @endif
          </p>
          <button class="btn btn-p btn-s" type="button" data-reinitialiser><svg class="ic"><use href="#i-undo"/></svg>Voir toutes les excursions</button>
        @endif
      </div>
    @endforelse
  </div>

  <div id="paginationResultats">
    {{ $excursions->links('partials.excursions.pagination') }}
  </div>
</div>
