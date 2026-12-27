<div id="resultats" aria-busy="false">
  <div class="flex flex-wrap items-center gap-x-2 gap-y-2 mt-3">
    <p id="resultCount" class="text-[12.5px] text-faint font-medium">
      {{ $excursions->total() }} {{ $excursions->total() > 1 ? __('excursions') : __('excursion') }}
      @if ($filtres->q !== null)
        {{ __('pour « :q »', ['q' => $filtres->q]) }}
      @endif
    </p>
    @if ($filtres->aDesFiltres())
      <div class="flex flex-wrap items-center gap-1.5 md:ml-auto">
        @if ($filtres->region !== null)
          <button class="chip chip-x" type="button" data-effacer="region" aria-label="{{ __('Retirer le filtre') }} {{ $filtres->region }}">{{ $filtres->region }}<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->categorie !== null)
          <button class="chip chip-x" type="button" data-effacer="categorie" aria-label="{{ __('Retirer le filtre') }} {{ $filtres->categorie->nomCourt() }}">{{ $filtres->categorie->nomCourt() }}<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->duree !== null)
          <button class="chip chip-x" type="button" data-effacer="duree" aria-label="{{ __('Retirer le filtre') }} {{ $filtres->duree->label() }}">{{ $filtres->duree->label() }}<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->q !== null)
          <button class="chip chip-x" type="button" data-effacer="q" aria-label="{{ __('Effacer la recherche') }}">« {{ $filtres->q }} »<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        @if ($filtres->favoris !== null)
          <button class="chip chip-x chip-fav" type="button" data-effacer="favoris"><svg class="ic"><use href="#i-heart"/></svg>{{ __('Favoris') }}<svg class="ic"><use href="#i-x"/></svg></button>
        @endif
        <button class="text-[12px] font-semibold text-clay hover:text-ink px-1.5" type="button" data-reinitialiser>{{ __('Tout effacer') }}</button>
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
          <h3>{{ __('De nouvelles excursions arrivent bientôt') }}</h3>
          <p>{{ __('Idrisse prépare les prochaines sorties de Baobab Free Life Travel. Écrivez-lui directement pour organiser une excursion sur mesure au Sénégal.') }}</p>
          <a class="btn btn-clay btn-s" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg>{{ __('Contacter Idrisse') }}</a>
        @else
          <h3>{{ __('Aucune excursion trouvée') }}</h3>
          <p>
            @if ($filtres->favoris !== null)
              {{ __('Votre carnet de favoris est vide pour l’instant. Touchez le cœur d’une sortie pour la garder sous la main.') }}
            @else
              {{ __('Aucune sortie ne correspond à ces critères. Essayez un autre mot-clé ou réinitialisez vos filtres.') }}
            @endif
          </p>
          <button class="btn btn-p btn-s" type="button" data-reinitialiser><svg class="ic"><use href="#i-undo"/></svg>{{ __('Voir toutes les excursions') }}</button>
        @endif
      </div>
    @endforelse
  </div>

  <div id="paginationResultats">
    {{ $excursions->links('partials.excursions.pagination') }}
  </div>
</div>
