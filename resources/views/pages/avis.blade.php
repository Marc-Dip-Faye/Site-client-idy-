@extends('layouts.app')

@section('page', 'avis')
@section('title', 'Avis des voyageurs — Idy, guide au Sénégal')
@section('description', 'Les retours de voyageurs sur nos excursions au Sénégal. Laissez votre note et votre témoignage.')

@section('content')
@php
    $noteMoyenne = (float) $statistiques['note_moyenne'];
    $etoilesPleines = (int) round($noteMoyenne);
    $noteSaisie = (int) old('note', 5);
@endphp
<main id="main" class="pt-[78px] md:pt-[108px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">
    <header class="max-w-3xl mb-8 md:mb-12">
      <p class="eyebrow">Avis voyageurs</p>
      <h1 class="display text-[clamp(32px,5.5vw,56px)]">Les souvenirs racontés par nos voyageurs.</h1>
      <p class="sec-sub text-[15.5px]">Les notes sont laissées directement par le public après une sortie avec Idy.</p>
    </header>

    @if (session('avis_ok'))
      <div class="alert border-ok/30 bg-[#EFF6F2] text-ok mb-6 flex items-center gap-2.5" role="status">
        <svg class="ic !w-5 !h-5 shrink-0"><use href="#i-check"/></svg>
        <span>{{ session('avis_ok') }}</span>
      </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[340px_1fr] lg:gap-9 items-start">
      <div class="flex flex-col gap-5 lg:sticky lg:top-[92px]">
        <section class="rate-card reveal">
          <div class="flex items-end justify-between gap-4">
            <div>
              <div class="rate-big">{{ number_format($noteMoyenne, 1, ',', ' ') }}</div>
              <div class="stars" aria-label="{{ number_format($noteMoyenne, 1, ',', ' ') }} étoiles sur 5">
                @for ($i = 0; $i < 5; $i++)
                  <svg class="ic st {{ $i >= $etoilesPleines ? 'off' : '' }}"><use href="#i-star"/></svg>
                @endfor
              </div>
            </div>
            <p class="!mb-1 text-right">{{ number_format($statistiques['avis'], 0, ',', ' ') }} avis cumulés</p>
          </div>
          <div class="mt-4">
            @foreach ($statistiques['categories'] as $categorie)
              <div class="bar"><span>{{ $categorie['nom_court'] }}</span><span class="track"><i style="--w:{{ $categorie['largeur'] }}%"></i></span><span class="num">{{ number_format($categorie['note'], 1, ',', ' ') }}</span></div>
            @endforeach
          </div>
          <a class="btn btn-clay w-full mt-5" href="#laisser-avis"><svg class="ic"><use href="#i-star"/></svg>Laisser une note</a>
        </section>

        <!-- Formulaire public d'avis -->
        <section id="laisser-avis" class="formcard">
          <p class="eyebrow">Votre expérience</p>
          <h2 class="font-serif text-[23px] mb-3">Noter une sortie</h2>

          @if ($errors->any())
            <div class="alert alert-error mb-4" role="alert">
              <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $msg)
                  <li>{{ $msg }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('avis.store') }}">
            @csrf
            <div class="field">
              <label>Votre note *</label>
              <div class="star-picker" data-star-picker>
                <input type="hidden" name="note" value="{{ $noteSaisie }}">
                @for ($n = 1; $n <= 5; $n++)
                  <button type="button" data-star-value="{{ $n }}" class="{{ $n <= $noteSaisie ? 'lit' : '' }}" aria-label="{{ $n }} étoile{{ $n > 1 ? 's' : '' }}">
                    <svg class="ic st"><use href="#i-star"/></svg>
                  </button>
                @endfor
              </div>
            </div>

            <div class="field">
              <label for="avis_excursion_id">Excursion visitée</label>
              <select id="avis_excursion_id" name="excursion_id">
                <option value="">Sortie générale avec Idy</option>
                @foreach ($catalogue as $item)
                  <option value="{{ $item->id }}" @selected((int) old('excursion_id') === $item->id)>{{ $item->nom }}</option>
                @endforeach
              </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-3">
              <div class="field">
                <label for="avis_nom">Votre nom *</label>
                <input id="avis_nom" name="nom" type="text" value="{{ old('nom') }}" placeholder="Awa Diop" required>
              </div>
              <div class="field">
                <label for="avis_ville">Ville <span class="text-faint font-normal">(facultatif)</span></label>
                <input id="avis_ville" name="ville" type="text" value="{{ old('ville') }}" placeholder="Dakar, Paris…">
              </div>
            </div>

            <div class="field">
              <label for="avis_commentaire">Votre retour *</label>
              <textarea id="avis_commentaire" name="commentaire" class="!h-[100px]" placeholder="Racontez votre journée avec Idy…" required>{{ old('commentaire') }}</textarea>
            </div>

            <button type="submit" class="btn btn-p w-full"><svg class="ic"><use href="#i-send"/></svg>Publier mon avis</button>
          </form>
        </section>
      </div>

      <div class="grid gap-4 md:grid-cols-2">
        @foreach ($avis as $retour)
          <article class="rcard">
            <header>
              <span class="ravatar" style="background:{{ $retour['couleur'] ?? '#1F5C60' }}">{{ collect(explode(' ', $retour['nom']))->map(fn (string $mot): string => mb_substr($mot, 0, 1))->take(2)->implode('') }}</span>
              <span><b>{{ $retour['nom'] }}</b><small>{{ $retour['ville'] ?: 'Voyageur' }}</small></span>
              <span class="stars" aria-label="{{ $retour['note'] }} sur 5">
                @for ($i = 0; $i < 5; $i++)
                  <svg class="ic st {{ $i >= $retour['note'] ? 'off' : '' }}"><use href="#i-star"/></svg>
                @endfor
              </span>
            </header>
            <p>« {{ $retour['texte'] }} »</p>
            <span class="rtag">{{ $retour['lieu'] }}</span>
          </article>
        @endforeach
      </div>
    </div>
  </div>
</main>
@endsection
