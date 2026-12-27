@extends('layouts.admin')

@php
  $edition = $destination->exists;
@endphp

@section('admin_nav', 'destinations')
@section('title', ($edition ? 'Modifier '.$destination->nom : 'Nouvelle destination').' — Baobab Free Life Travel')

@section('content')
<div class="mb-5">
  <a href="{{ route('admin.destinations.index') }}" class="text-[13px] font-semibold text-sea hover:text-clay">← Retour aux destinations</a>
  <h1 class="display text-[clamp(26px,5vw,36px)] mt-1">{{ $edition ? 'Modifier « '.$destination->nom.' »' : 'Nouvelle destination' }}</h1>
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

<form method="POST" action="{{ $edition ? route('admin.destinations.update', $destination) : route('admin.destinations.store') }}" enctype="multipart/form-data" class="formcard space-y-4">
  @csrf
  @if ($edition) @method('PUT') @endif

  <div class="grid md:grid-cols-2 gap-x-4">
    <div class="field">
      <label for="nom">Nom de la région / destination *</label>
      <input id="nom" name="nom" type="text" value="{{ old('nom', $destination->nom) }}" placeholder="Ex. Casamance, Dakar, Saly…" required>
    </div>
    <div class="field">
      <label for="ordre">Ordre d’affichage</label>
      <input id="ordre" name="ordre" type="number" min="0" max="999" value="{{ old('ordre', $destination->ordre ?? 0) }}">
    </div>
  </div>

  <div class="field">
    <label for="accroche">Phrase d’accroche *</label>
    <input id="accroche" name="accroche" type="text" maxlength="200" value="{{ old('accroche', $destination->accroche) }}" placeholder="Ex. Plages dorées, bolongs et forêts tropicales" required>
  </div>

  <div class="grid md:grid-cols-[200px_1fr] gap-5 items-start pt-2">
    <div class="img-frame rounded-[16px] aspect-[16/10] border border-line {{ $destination->photo ? '' : 'img-ready' }}">
      <img id="destPreview" data-img @if ($destination->photo) src="{{ $destination->photoPourLargeur(640) }}" @endif alt="" class="{{ $destination->photo ? '' : 'hidden' }}">
      <div id="destPlaceholder" class="recap-placeholder !text-[13px] {{ $destination->photo ? 'hidden' : '' }}">Aperçu photo</div>
    </div>

    <div>
      <div class="field">
        <label for="photo_file">Importer une photo depuis l’appareil</label>
        <input id="photo_file" name="photo_file" type="file" accept="image/jpeg,image/png,image/webp" data-preview-target="#destPreview" data-preview-placeholder="#destPlaceholder" class="!h-auto !py-2.5">
      </div>
      <div class="field">
        <label for="photo_url">Ou lien URL de la photo</label>
        <input id="photo_url" name="photo_url" type="text" value="{{ old('photo_url', $destination->photo_url) }}" placeholder="https://…">
      </div>
      <div class="field">
        <label for="photo_alt">Texte alternatif de la photo</label>
        <input id="photo_alt" name="photo_alt" type="text" value="{{ old('photo_alt', $destination->photo_alt) }}" placeholder="Ex. Pirogues sur le fleuve Casamance">
      </div>
    </div>
  </div>

  <label class="flex items-center gap-3 p-3.5 rounded-[14px] bg-mist border border-line cursor-pointer">
    <input type="hidden" name="actif" value="0">
    <input type="checkbox" name="actif" value="1" @checked(old('actif', $destination->actif ?? true)) class="w-5 h-5 accent-clay rounded">
    <span><b class="block text-[14px]">Afficher cette destination sur le site</b></span>
  </label>

  <div class="flex flex-col sm:flex-row gap-3 pt-2">
    <button type="submit" class="btn btn-clay"><svg class="ic"><use href="#i-check"/></svg>{{ $edition ? 'Enregistrer' : 'Ajouter la destination' }}</button>
    <a href="{{ route('admin.destinations.index') }}" class="btn btn-ghost">Annuler</a>
  </div>
</form>
@endsection
