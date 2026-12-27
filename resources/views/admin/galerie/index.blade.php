@extends('layouts.admin')

@section('admin_nav', 'galerie')
@section('title', 'Galerie photos — Baobab Free Life Travel')

@section('content')
<div class="admin-page-head">
  <div>
    <p class="eyebrow">Activités en images</p>
    <div class="flex items-center gap-3 flex-wrap">
      <h1 class="display text-[clamp(28px,5vw,38px)]">Galerie photos</h1>
      <span class="px-3 py-1 rounded-full bg-white border border-line text-[12px] font-semibold text-soft">{{ $photos->total() }} photo{{ $photos->total() > 1 ? 's' : '' }}</span>
    </div>
    <p class="text-[14px] text-soft mt-1.5">Ajoutez vos plus beaux moments d’excursions : ils s’affichent sur l’accueil et dans l’onglet Galerie.</p>
  </div>
  <a href="{{ route('galerie') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-s self-start sm:self-auto">Voir la galerie publique <svg class="ic !w-3.5 !h-3.5"><use href="#i-arrow"/></svg></a>
</div>

@if ($errors->any())
  <div class="alert alert-error mb-5" role="alert">
    <ul class="list-disc pl-4 space-y-0.5">
      @foreach ($errors->all() as $msg)
        <li>{{ $msg }}</li>
      @endforeach
    </ul>
  </div>
@endif

<!-- Ajout rapide (1 ou plusieurs photos depuis le téléphone ou URL) -->
<form method="POST" action="{{ route('admin.galerie.store') }}" enctype="multipart/form-data" class="admin-card p-5 md:p-6 mb-7">
  @csrf
  <div class="flex items-start gap-3.5 mb-5">
    <span class="admin-section-icon bg-[#FDF1E8] text-clay"><svg class="ic"><use href="#i-photo"/></svg></span>
    <div>
      <h2 class="font-serif text-[22px] leading-tight">Ajouter des photos à la galerie</h2>
      <p class="text-[13px] text-soft mt-0.5">Importez une ou plusieurs photos depuis votre téléphone/ordinateur, ou collez un lien image.</p>
    </div>
  </div>

  <div class="grid md:grid-cols-2 gap-x-4">
    <div class="field">
      <label for="photo_files">Importer depuis l’appareil (plusieurs possibles · max 5 Mo)</label>
      <div class="admin-file-box">
        <input id="photo_files" name="photo_files[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="!border-0 !bg-transparent !p-0 !h-auto !shadow-none text-[13.5px]">
      </div>
    </div>
    <div class="field">
      <label for="photo_url">Ou lien URL d’une photo</label>
      <input id="photo_url" name="photo_url" type="text" value="{{ old('photo_url') }}" placeholder="https://…">
    </div>
    <div class="field">
      <label for="titre">Titre de l’activité</label>
      <input id="titre" name="titre" type="text" value="{{ old('titre') }}" placeholder="Ex. Pirogue dans le delta du Saloum">
    </div>
    <div class="field">
      <label for="lieu">Lieu</label>
      <input id="lieu" name="lieu" type="text" value="{{ old('lieu') }}" placeholder="Ex. Île de Gorée, Lompoul, Bandia…">
    </div>
    <div class="field">
      <label for="categorie">Thème</label>
      <select id="categorie" name="categorie">
        @foreach ($categories as $cle => $libelle)
          <option value="{{ $cle }}" @selected(old('categorie', 'Moments') === $cle)>{{ $libelle }}</option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label for="legende">Légende (facultatif)</label>
      <input id="legende" name="legende" type="text" maxlength="255" value="{{ old('legende') }}" placeholder="Un petit mot sur ce moment…">
    </div>
  </div>

  <input type="hidden" name="actif" value="1">
  <button type="submit" class="btn btn-clay"><svg class="ic"><use href="#i-plus"/></svg>Ajouter à la galerie</button>
</form>

<!-- Filtre par thème -->
<div class="admin-toolbar mb-5">
  <div class="chiprow flex flex-nowrap overflow-x-auto gap-2">
    <a href="{{ route('admin.galerie.index') }}" class="chip {{ $categorie === '' ? 'active' : '' }}">Toutes</a>
    @foreach ($categories as $cle => $libelle)
      <a href="{{ route('admin.galerie.index', ['categorie' => $cle]) }}" class="chip {{ $categorie === $cle ? 'active' : '' }}">{{ $libelle }}</a>
    @endforeach
  </div>
</div>

<!-- Grille des photos existantes -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @forelse ($photos as $photo)
    <article class="admin-card admin-card-hover overflow-hidden flex flex-col group">
      <div class="aspect-[4/3] img-frame relative">
        <img data-img src="{{ $photo->photoPourLargeur(640) }}" alt="{{ $photo->texteAlternatif() }}" loading="lazy" class="transition duration-500 group-hover:scale-105">
        <span class="xbadge">{{ $photo->categorie ?: 'Moments' }}</span>
        <span class="absolute top-3 right-3 status-pill !bg-white/92 backdrop-blur-sm {{ $photo->actif ? 'status-confirmee' : 'status-annulee' }}">{{ $photo->actif ? 'Visible' : 'Masquée' }}</span>
      </div>

      <div class="p-4 flex-1 flex flex-col">
        <h3 class="font-serif text-[20px] leading-snug text-ink">{{ $photo->titre }}</h3>
        @if ($photo->lieu)
          <p class="text-[12px] text-sea font-semibold mt-1">{{ $photo->lieu }}</p>
        @endif
        @if ($photo->legende)
          <p class="text-[12.5px] text-soft mt-1.5 line-clamp-2 leading-relaxed">{{ $photo->legende }}</p>
        @endif

        <div class="flex items-center gap-2 mt-auto pt-4 border-t border-line/70">
          <a href="{{ route('admin.galerie.edit', $photo) }}" class="btn btn-p !h-9 !px-3.5 !text-[12px] flex-1">Modifier</a>
          <form method="POST" action="{{ route('admin.galerie.toggle', $photo) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-ghost !h-9 !px-3 !text-[12px]">{{ $photo->actif ? 'Masquer' : 'Afficher' }}</button>
          </form>
          <form method="POST" action="{{ route('admin.galerie.destroy', $photo) }}" onsubmit="return confirm('Supprimer cette photo de la galerie ?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-ghost !h-9 !px-2.5 !text-coral" aria-label="Supprimer"><svg class="ic !w-4 !h-4"><use href="#i-trash"/></svg></button>
          </form>
        </div>
      </div>
    </article>
  @empty
    <div class="empty">
      <svg class="ic"><use href="#i-photo"/></svg>
      <h3>Aucune photo dans la galerie</h3>
      <p>Importez vos premières photos d’activités avec le formulaire ci-dessus.</p>
    </div>
  @endforelse
</div>

@if ($photos->hasPages())
  <div class="mt-6">{{ $photos->links('partials.excursions.pagination') }}</div>
@endif
@endsection
