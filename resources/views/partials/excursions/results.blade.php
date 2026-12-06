<div id="resultats" aria-busy="false">
  <div class="flex flex-wrap items-center gap-x-2 gap-y-1.5 mt-1">
    <p id="resultCount" class="text-xs text-faint font-medium">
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
        <button class="text-[12px] font-bold text-sea-deep hover:text-marine px-1" type="button" data-reinitialiser>Tout effacer</button>
      </div>
    @endif
  </div>

  <div class="grid grid-cols-2 gap-3 mt-4 pb-2 sm:gap-4 md:grid-cols-2 lg:grid-cols-3 md:gap-5 md:mt-6 md:pb-0" id="xGrid">
    @forelse ($excursions as $excursion)
      @include('partials.excursions.card', ['excursion' => $excursion, 'index' => $loop->index])
    @empty
      <div class="empty">
        <svg class="ic"><use href="#i-compass"/></svg>
        <h3>Aucune excursion trouvée</h3>
        <p>
          @if ($filtres->favoris !== null)
            Votre carnet de favoris est vide pour l’instant. Touchez le ♥ d’une excursion.
          @else
            Aucune excursion ne correspond à ces critères. Essayez un autre mot-clé ou élargissez vos filtres.
          @endif
        </p>
        <button class="btn btn-ghost" type="button" data-reinitialiser><svg class="ic"><use href="#i-undo"/></svg>Réinitialiser</button>
      </div>
    @endforelse
  </div>

  <div id="paginationResultats">
    {{ $excursions->links('partials.excursions.pagination') }}
  </div>
</div>
