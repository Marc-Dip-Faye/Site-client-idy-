@extends('layouts.admin')

@section('admin_nav', 'destinations')
@section('title', 'Destinations / Lieux — Baobab Free Life Travel')

@section('content')
<div class="admin-page-head">
  <div>
    <p class="eyebrow">Régions & territoires</p>
    <div class="flex items-center gap-3 flex-wrap">
      <h1 class="display text-[clamp(28px,5vw,38px)]">Destinations & lieux</h1>
      <span class="px-3 py-1 rounded-full bg-white border border-line text-[12px] font-semibold text-soft">{{ $destinations->count() }} lieu{{ $destinations->count() > 1 ? 'x' : '' }}</span>
    </div>
    <p class="text-[14px] text-soft mt-1.5">Chaque excursion est reliée à l’un de ces lieux. Ajoutez une région avec sa photo et son accroche.</p>
  </div>
  <a href="{{ route('admin.destinations.create') }}" class="btn btn-clay"><svg class="ic"><use href="#i-plus"/></svg>Ajouter un lieu</a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @forelse ($destinations as $destination)
    @php
      $nbSorties = $comptes[$destination->nom] ?? 0;
    @endphp
    <article class="admin-card admin-card-hover overflow-hidden flex flex-col group">
      <div class="aspect-[16/10] img-frame relative {{ $destination->photo ? '' : 'img-ready' }}">
        @if ($destination->photo)
          <img data-img src="{{ $destination->photoPourLargeur(640) }}" alt="{{ $destination->texteAlternatifPhoto() }}" loading="lazy" class="transition duration-500 group-hover:scale-105">
        @else
          <svg class="scene"><use href="#{{ $destination->scene }}"/></svg>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#0C1F26]/75 via-[#0C1F26]/15 to-transparent pointer-events-none"></div>
        <span class="xbadge">{{ $nbSorties }} excursion{{ $nbSorties > 1 ? 's' : '' }}</span>
        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-end justify-between gap-2 text-mist">
          <h2 class="font-serif text-[23px] leading-none text-mist">{{ $destination->nom }}</h2>
          <span class="w-4 h-4 rounded-full border-2 border-white/80 shrink-0" style="background: {{ $destination->couleur ?: '#1F5C60' }}" title="Couleur d’accent"></span>
        </div>
      </div>

      <div class="p-4 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 mb-1.5">
          <span class="status-pill {{ $destination->actif ? 'status-confirmee' : 'status-annulee' }}">{{ $destination->actif ? 'Visible' : 'Masquée' }}</span>
          <span class="text-[11.5px] font-medium text-faint">Ordre #{{ $destination->ordre }}</span>
        </div>
        <p class="text-[13.5px] text-soft leading-relaxed mt-1">{{ $destination->accroche }}</p>

        <div class="flex items-center gap-2 mt-auto pt-4 border-t border-line/70">
          <a href="{{ route('admin.destinations.edit', $destination) }}" class="btn btn-p btn-s flex-1">Modifier</a>
          <form method="POST" action="{{ route('admin.destinations.destroy', $destination) }}" onsubmit="return confirm('Supprimer cette destination ?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-ghost btn-s !px-3 !text-coral" aria-label="Supprimer {{ $destination->nom }}"><svg class="ic"><use href="#i-trash"/></svg></button>
          </form>
        </div>
      </div>
    </article>
  @empty
    <div class="empty">
      <svg class="ic"><use href="#i-map"/></svg>
      <h3>Aucune destination enregistrée</h3>
      <p>Ajoutez les régions couvertes par vos excursions.</p>
      <a href="{{ route('admin.destinations.create') }}" class="btn btn-clay">Ajouter un lieu</a>
    </div>
  @endforelse
</div>
@endsection
