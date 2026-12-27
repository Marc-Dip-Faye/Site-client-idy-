@extends('layouts.admin')

@php
  $edition = $excursion->exists;
@endphp

@section('admin_nav', 'excursions')
@section('title', ($edition ? 'Modifier '.$excursion->nom : 'Nouvelle excursion').' — Baobab Free Life Travel')

@section('content')
<div class="flex items-center justify-between gap-3 mb-5">
  <div>
    <a href="{{ route('admin.excursions.index') }}" class="text-[13px] font-semibold text-sea hover:text-clay">← Retour aux excursions</a>
    <h1 class="display text-[clamp(26px,5vw,36px)] mt-1">{{ $edition ? 'Modifier « '.$excursion->nom.' »' : 'Nouvelle excursion' }}</h1>
  </div>
  @if ($edition && $excursion->actif)
    <a href="{{ route('excursions.show', $excursion->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-s hidden sm:inline-flex">Voir la fiche</a>
  @endif
</div>

@if ($errors->any())
  <div class="alert alert-error mb-5" role="alert">
    <p class="font-semibold mb-1">Corrigez les champs suivants :</p>
    <ul class="list-disc pl-4 space-y-0.5">
      @foreach ($errors->all() as $msg)
        <li>{{ $msg }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ $edition ? route('admin.excursions.update', $excursion) : route('admin.excursions.store') }}" enctype="multipart/form-data" class="space-y-5">
  @csrf
  @if ($edition) @method('PUT') @endif

  <!-- 1. Infos générales -->
  <section class="formcard">
    <h2 class="font-serif text-[22px] mb-4">1 · Informations principales</h2>
    <div class="grid md:grid-cols-2 gap-x-4">
      <div class="field">
        <label for="nom">Nom de l’excursion *</label>
        <input id="nom" name="nom" type="text" value="{{ old('nom', $excursion->nom) }}" placeholder="Ex. Île de Gorée" required>
      </div>
      <div class="field">
        <div class="flex items-center justify-between gap-2 mb-1">
          <label for="region" class="!mb-0">Lieu / Destination *</label>
          <a href="{{ route('admin.destinations.create') }}" class="text-[12px] font-semibold text-sea hover:text-clay">+ Ajouter un lieu</a>
        </div>
        @php
          $regionSelectionnee = old('region', $excursion->region);
        @endphp
        <select id="region" name="region" required>
          <option value="">Choisir un lieu existant…</option>
          @foreach ($destinations as $dest)
            <option value="{{ $dest->nom }}" @selected($regionSelectionnee === $dest->nom)>{{ $dest->nom }}</option>
          @endforeach
        </select>
        @if ($destinations->isEmpty())
          <small class="text-[12px] text-coral block mt-1">Aucun lieu enregistré. <a href="{{ route('admin.destinations.create') }}" class="underline font-semibold">Créez d’abord un lieu</a> avant d’ajouter une excursion.</small>
        @endif
      </div>
      <div class="field">
        <label for="categorie">Catégorie *</label>
        <select id="categorie" name="categorie" required>
          @foreach ($categories as $cat)
            <option value="{{ $cat->value }}" @selected(old('categorie', $excursion->categorie?->value) === $cat->value)>{{ $cat->label() }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="duree">Durée *</label>
        <select id="duree" name="duree" required>
          @foreach ($durees as $dur)
            <option value="{{ $dur->value }}" @selected(old('duree', $excursion->duree?->value) === $dur->value)>{{ $dur->label() }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="localisation">Localisation précise</label>
        <input id="localisation" name="localisation" type="text" value="{{ old('localisation', $excursion->localisation) }}" placeholder="Ex. Niaga, à 35 km de Dakar">
      </div>
      <div class="field">
        <label for="horaire_depart">Horaire indicatif</label>
        <input id="horaire_depart" name="horaire_depart" type="text" value="{{ old('horaire_depart', $excursion->horaire_depart) }}" placeholder="Ex. Environ 8 h">
      </div>
      <div class="field">
        <label for="groupe_max">Voyageurs max par groupe *</label>
        <input id="groupe_max" name="groupe_max" type="number" min="1" max="50" value="{{ old('groupe_max', $excursion->groupe_max ?: 12) }}" required>
      </div>
      <div class="field">
        <label for="niveau">Niveau</label>
        <input id="niveau" name="niveau" type="text" value="{{ old('niveau', $excursion->niveau) }}" placeholder="Ex. Tous niveaux, Facile, Modéré">
      </div>
      <div class="field">
        <label for="badge">Badge mis en avant (facultatif)</label>
        <input id="badge" name="badge" type="text" value="{{ old('badge', $excursion->badge) }}" placeholder="Ex. Patrimoine UNESCO, Coup de cœur, Safari">
      </div>
      <div class="field">
        <label for="ordre">Ordre d’affichage</label>
        <input id="ordre" name="ordre" type="number" min="0" max="999" value="{{ old('ordre', $excursion->ordre ?? 0) }}">
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-x-4">
      <div class="field">
        <label for="slug">Lien (slug) <span class="text-faint font-normal">(auto si vide)</span></label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $excursion->slug) }}" placeholder="ile-de-goree">
      </div>
      <div class="field">
        <label for="scene">Illustration de secours</label>
        <select id="scene" name="scene">
          @foreach ($scenes as $cle => $libelle)
            <option value="{{ $cle }}" @selected(old('scene', $excursion->scene) === $cle)>{{ $libelle }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <label class="flex items-center gap-3 p-3.5 rounded-[14px] bg-mist border border-line cursor-pointer">
      <input type="hidden" name="actif" value="0">
      <input type="checkbox" name="actif" value="1" @checked(old('actif', $excursion->actif ?? true)) class="w-5 h-5 accent-clay rounded">
      <span><b class="block text-[14px]">Publier cette excursion sur le site</b><small class="text-[12px] text-faint">Décochez pour la garder en brouillon.</small></span>
    </label>
  </section>

  <!-- 2. Textes & prestations -->
  <section class="formcard">
    <h2 class="font-serif text-[22px] mb-4">2 · Description & ce qui est prévu</h2>
    <div class="field">
      <label for="resume">Résumé court (max 200 caractères) *</label>
      <input id="resume" name="resume" type="text" maxlength="200" value="{{ old('resume', $excursion->resume) }}" placeholder="Une phrase claire qui donne envie de découvrir ce lieu…" required>
    </div>
    <div class="field">
      <label for="description">Description complète *</label>
      <textarea id="description" name="description" class="!h-[160px]" required placeholder="Racontez le déroulement de la sortie, l’ambiance, ce qu’on y voit…">{{ old('description', $excursion->description) }}</textarea>
    </div>
    <div class="field !mb-0">
      <label for="inclus_texte">Ce qui est prévu <span class="text-faint font-normal">(une ligne par élément)</span></label>
      <textarea id="inclus_texte" name="inclus_texte" class="!h-[120px]" placeholder="Transport&#10;Guide accompagnateur&#10;Traversée en chaloupe">{{ old('inclus_texte', implode("\n", (array) ($excursion->inclus ?? []))) }}</textarea>
    </div>
  </section>

  <!-- 3. Photo de couverture -->
  <section class="formcard">
    <h2 class="font-serif text-[22px] mb-1">3 · Photo de couverture</h2>
    <p class="text-[13px] text-soft mb-4">Importez une photo depuis votre téléphone ou ordinateur (JPG, PNG, WebP · max 5 Mo), ou collez un lien image.</p>

    <div class="grid md:grid-cols-[220px_1fr] gap-5 items-start">
      <div class="img-frame rounded-[16px] aspect-[16/10] border border-line {{ $excursion->photo ? '' : 'img-ready' }}">
        <img id="coverPreview" data-img @if ($excursion->photo) src="{{ $excursion->photoPourLargeur(640) }}" @endif alt="" class="{{ $excursion->photo ? '' : 'hidden' }}">
        <div id="coverPlaceholder" class="recap-placeholder !text-[14px] {{ $excursion->photo ? 'hidden' : '' }}">Aperçu photo</div>
      </div>

      <div>
        <div class="field">
          <label for="photo_file">Importer depuis l’appareil</label>
          <input id="photo_file" name="photo_file" type="file" accept="image/jpeg,image/png,image/webp" data-preview-target="#coverPreview" data-preview-placeholder="#coverPlaceholder" class="!h-auto !py-2.5">
        </div>
        <div class="field">
          <label for="photo_url">Ou lien URL de la photo</label>
          <input id="photo_url" name="photo_url" type="text" value="{{ old('photo_url', $excursion->photo_url) }}" placeholder="https://… ou /storage/…">
        </div>
        <div class="field !mb-0">
          <label for="photo_alt">Description de la photo (accessibilité)</label>
          <input id="photo_alt" name="photo_alt" type="text" value="{{ old('photo_alt', $excursion->photo_alt) }}" placeholder="Ex. Ruelle colorée de l’île de Gorée">
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Galerie photos -->
  <section class="formcard">
    <h2 class="font-serif text-[22px] mb-1">4 · Galerie photos</h2>
    <p class="text-[13px] text-soft mb-4">Ajoutez plusieurs photos pour le carrousel et la visionneuse plein écran de la fiche.</p>

    @if (! empty($excursion->galerie))
      <div class="mb-5">
        <p class="text-[12px] font-semibold uppercase tracking-[.1em] text-faint mb-2.5">Photos actuelles (cochez pour retirer)</p>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
          @php
            $galerieBrute = is_array($excursion->galerie) ? $excursion->galerie : [];
          @endphp
          @foreach ($galerieBrute as $entree)
            @php
              $gUrl = is_string($entree) ? $entree : ($entree['url'] ?? '');
              $gLeg = is_array($entree) ? ($entree['legende'] ?? null) : null;
            @endphp
            @if ($gUrl)
              <label class="block bg-mist border border-line rounded-[14px] p-2 cursor-pointer">
                <div class="aspect-[4/3] rounded-[10px] overflow-hidden mb-2 img-frame">
                  <img data-img src="{{ \App\Models\Excursion::optimiserUrlPhoto($gUrl, 320) }}" alt="" loading="lazy">
                </div>
                <span class="flex items-center gap-1.5 text-[12px] text-coral font-medium">
                  <input type="checkbox" name="galerie_supprimer[]" value="{{ $gUrl }}" class="accent-coral">
                  <span>Retirer</span>
                </span>
                @if ($gLeg)<small class="block text-[11px] text-faint truncate mt-0.5">{{ $gLeg }}</small>@endif
              </label>
            @endif
          @endforeach
        </div>
      </div>
    @endif

    <div class="field">
      <label for="galerie_files">Importer de nouvelles photos (plusieurs fichiers possibles)</label>
      <input id="galerie_files" name="galerie_files[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="!h-auto !py-2.5">
    </div>
    <div class="field !mb-0">
      <label for="galerie_nouvelles_urls">Ou ajouter des liens URL <span class="text-faint font-normal">(une ligne par photo, format : url | légende)</span></label>
      <textarea id="galerie_nouvelles_urls" name="galerie_nouvelles_urls" class="!h-[90px]" placeholder="https://images.pexels.com/… | Pirogue au couchant">{{ old('galerie_nouvelles_urls') }}</textarea>
    </div>
  </section>

  <!-- Note info publique -->
  <div class="rounded-[16px] bg-mist2 border border-line px-4 py-3 text-[13px] text-soft flex items-center gap-2.5">
    <svg class="ic !w-4 !h-4 text-sea shrink-0"><use href="#i-star"/></svg>
    <span>Les notes et le nombre d’avis sont calculés automatiquement à partir des avis déposés par les voyageurs.</span>
  </div>

  <!-- Actions -->
  <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
    <button type="submit" class="btn btn-clay"><svg class="ic"><use href="#i-check"/></svg>{{ $edition ? 'Enregistrer les modifications' : 'Créer l’excursion' }}</button>
    <a href="{{ route('admin.excursions.index') }}" class="btn btn-ghost">Annuler</a>
  </div>
</form>

@if ($edition)
  <div class="mt-8 pt-6 border-t border-line flex items-center justify-between gap-4 flex-wrap">
    <div>
      <b class="text-[14px] text-coral block">Supprimer cette excursion</b>
      <small class="text-[12.5px] text-faint">Impossible si des demandes de réservation y sont déjà liées.</small>
    </div>
    <form method="POST" action="{{ route('admin.excursions.destroy', $excursion) }}" onsubmit="return confirm('Supprimer définitivement cette excursion ?')">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-ghost !border-coral/40 !text-coral btn-s"><svg class="ic"><use href="#i-trash"/></svg>Supprimer</button>
    </form>
  </div>
@endif
@endsection
