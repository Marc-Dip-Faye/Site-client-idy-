@extends('layouts.admin')

@section('admin_nav', 'excursions')
@section('title', 'Excursions — Baobab Free Life Travel')

@section('content')
<div class="admin-page-head">
  <div>
    <p class="eyebrow">Catalogue des circuits</p>
    <div class="flex items-center gap-3 flex-wrap">
      <h1 class="display text-[clamp(28px,5vw,38px)]">Excursions & sorties</h1>
      <span class="px-3 py-1 rounded-full bg-white border border-line text-[12px] font-semibold text-soft">{{ $excursions->total() }} sortie{{ $excursions->total() > 1 ? 's' : '' }}</span>
    </div>
  </div>
  <a href="{{ route('admin.excursions.create') }}" class="btn btn-clay"><svg class="ic"><use href="#i-plus"/></svg>Ajouter une excursion</a>
</div>

<form method="GET" action="{{ route('admin.excursions.index') }}" class="admin-toolbar flex flex-col sm:flex-row gap-2.5 mb-6">
  <label class="searchbox flex-1 !bg-mist/70">
    <svg class="ic"><use href="#i-search"/></svg>
    <input type="search" name="q" value="{{ $q }}" placeholder="Rechercher par nom, région, catégorie…">
  </label>
  <div class="flex gap-2 items-center overflow-x-auto pb-0.5 sm:pb-0">
    <a href="{{ route('admin.excursions.index', array_filter(['q' => $q])) }}" class="chip {{ $statut === '' ? 'active' : '' }}">Toutes</a>
    <a href="{{ route('admin.excursions.index', array_filter(['q' => $q, 'statut' => 'actif'])) }}" class="chip {{ $statut === 'actif' ? 'active' : '' }}">Publiées</a>
    <a href="{{ route('admin.excursions.index', array_filter(['q' => $q, 'statut' => 'brouillon'])) }}" class="chip {{ $statut === 'brouillon' ? 'active' : '' }}">Masquées</a>
  </div>
</form>

<div class="grid gap-4">
  @forelse ($excursions as $excursion)
    <article class="admin-card admin-card-hover p-4 md:p-5 flex flex-col sm:flex-row sm:items-center gap-4 group">
      <div class="w-full sm:w-[144px] aspect-[16/10] sm:aspect-[4/3] rounded-[16px] overflow-hidden shrink-0 img-frame relative {{ $excursion->photo ? '' : 'img-ready' }}">
        @if ($excursion->photo)
          <img data-img src="{{ $excursion->photoPourLargeur(480) }}" alt="{{ $excursion->texteAlternatifPhoto() }}" loading="lazy" class="transition duration-500 group-hover:scale-105">
        @else
          <svg class="scene"><use href="#{{ $excursion->scene_symbol }}"/></svg>
        @endif
        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-[#0C1F26]/75 backdrop-blur-sm text-mist text-[10.5px] font-semibold">{{ $excursion->region }}</span>
      </div>

      <div class="flex-1 min-w-0">
        <div class="flex items-center gap-2 flex-wrap">
          <a href="{{ route('admin.excursions.edit', $excursion) }}" class="font-serif text-[22px] leading-tight text-ink hover:text-clay transition">{{ $excursion->nom }}</a>
          <span class="status-pill {{ $excursion->actif ? 'status-confirmee' : 'status-annulee' }}">{{ $excursion->actif ? 'Publiée' : 'Masquée' }}</span>
          @if ($excursion->badge)
            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#F4EFE6] text-soft">{{ $excursion->badge }}</span>
          @endif
        </div>

        <div class="flex flex-wrap items-center gap-x-3.5 gap-y-1 text-[13px] text-soft mt-1.5">
          <span>{{ $excursion->categorie?->nomCourt() }}</span>
          <span class="text-line">•</span>
          <span>{{ $excursion->duree?->label() }}</span>
          <span class="text-line">•</span>
          <span>Max {{ $excursion->groupe_max }} pers.</span>
        </div>

        <div class="flex flex-wrap items-center gap-2 mt-2.5">
          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#FEF6E4] text-sun text-[11.5px] font-semibold">
            ★ {{ $excursion->note !== null && $excursion->avis_count > 0 ? $excursion->note_formate.' / 5' : 'Aucune note' }}
            <span class="text-soft font-normal">({{ $excursion->avis_count }} avis)</span>
          </span>
          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-mist text-soft text-[11.5px] font-medium border border-line">
            <svg class="ic !w-3.5 !h-3.5 text-sea"><use href="#i-ticket"/></svg>
            {{ $excursion->reservations_count }} demande{{ $excursion->reservations_count > 1 ? 's' : '' }}
          </span>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2 shrink-0 pt-3 sm:pt-0 border-t sm:border-t-0 border-line">
        <a href="{{ route('admin.excursions.edit', $excursion) }}" class="btn btn-p !h-9 !px-4 !text-[12.5px]">Modifier</a>
        <form method="POST" action="{{ route('admin.excursions.toggle', $excursion) }}">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-ghost !h-9 !px-3.5 !text-[12.5px]">{{ $excursion->actif ? 'Masquer' : 'Publier' }}</button>
        </form>
        @if ($excursion->actif)
          <a href="{{ route('excursions.show', $excursion->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost !h-9 !px-3 !text-[12.5px]" title="Voir la fiche publique">Voir</a>
        @endif
      </div>
    </article>
  @empty
    <div class="empty">
      <svg class="ic"><use href="#i-compass"/></svg>
      <h3>Aucune excursion</h3>
      <p>Ajoutez votre première sortie pour l’afficher sur le site public.</p>
      <a href="{{ route('admin.excursions.create') }}" class="btn btn-clay">Ajouter une excursion</a>
    </div>
  @endforelse
</div>

@if ($excursions->hasPages())
  <div class="mt-6">{{ $excursions->links('partials.excursions.pagination') }}</div>
@endif
@endsection
