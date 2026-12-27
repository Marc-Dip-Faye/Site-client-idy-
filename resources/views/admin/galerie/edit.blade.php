@extends('layouts.admin')

@section('admin_nav', 'galerie')
@section('title', 'Modifier une photo — Baobab Free Life Travel')

@section('content')
<div class="mb-5">
  <a href="{{ route('admin.galerie.index') }}" class="text-[13px] font-semibold text-sea hover:text-clay">← Retour à la galerie</a>
  <h1 class="display text-[clamp(26px,5vw,36px)] mt-1">Modifier « {{ $photo->titre }} »</h1>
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

<form method="POST" action="{{ route('admin.galerie.update', $photo) }}" enctype="multipart/form-data" class="formcard space-y-4">
  @csrf @method('PUT')

  <div class="grid md:grid-cols-[220px_1fr] gap-5 items-start">
    <div class="img-frame rounded-[16px] aspect-[4/3] border border-line">
      <img id="galPreview" data-img src="{{ $photo->photoPourLargeur(640) }}" alt="{{ $photo->texteAlternatif() }}">
    </div>
    <div>
      <div class="field">
        <label for="photo_file">Remplacer la photo (fichier)</label>
        <input id="photo_file" name="photo_file" type="file" accept="image/jpeg,image/png,image/webp" data-preview-target="#galPreview" class="!h-auto !py-2.5">
      </div>
      <div class="field !mb-0">
        <label for="photo_url">Ou lien URL</label>
        <input id="photo_url" name="photo_url" type="text" value="{{ old('photo_url', $photo->photo_url) }}">
      </div>
    </div>
  </div>

  <div class="grid md:grid-cols-2 gap-x-4 pt-2">
    <div class="field">
      <label for="titre">Titre *</label>
      <input id="titre" name="titre" type="text" value="{{ old('titre', $photo->titre) }}" required>
    </div>
    <div class="field">
      <label for="lieu">Lieu</label>
      <input id="lieu" name="lieu" type="text" value="{{ old('lieu', $photo->lieu) }}">
    </div>
    <div class="field">
      <label for="categorie">Thème</label>
      <select id="categorie" name="categorie">
        @foreach ($categories as $cle => $libelle)
          <option value="{{ $cle }}" @selected(old('categorie', $photo->categorie) === $cle)>{{ $libelle }}</option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label for="ordre">Ordre d’affichage</label>
      <input id="ordre" name="ordre" type="number" min="0" max="999" value="{{ old('ordre', $photo->ordre) }}">
    </div>
  </div>

  <div class="field">
    <label for="legende">Légende</label>
    <input id="legende" name="legende" type="text" maxlength="255" value="{{ old('legende', $photo->legende) }}">
  </div>

  <label class="flex items-center gap-3 p-3.5 rounded-[14px] bg-mist border border-line cursor-pointer">
    <input type="hidden" name="actif" value="0">
    <input type="checkbox" name="actif" value="1" @checked(old('actif', $photo->actif)) class="w-5 h-5 accent-clay rounded">
    <span><b class="block text-[14px]">Afficher cette photo dans la galerie</b></span>
  </label>

  <div class="flex flex-col sm:flex-row gap-3 pt-2">
    <button type="submit" class="btn btn-clay"><svg class="ic"><use href="#i-check"/></svg>Enregistrer</button>
    <a href="{{ route('admin.galerie.index') }}" class="btn btn-ghost">Annuler</a>
  </div>
</form>
@endsection
