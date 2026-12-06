@extends('layouts.app')

@section('page', 'avis')
@section('title', 'Avis des voyageurs — Idy, guide au Sénégal')
@section('description', 'Les retours de voyageurs sur nos excursions au Sénégal.')

@section('content')
@php
$retours = [
 ['Awa Diop', 'Dakar', 'Île de Gorée', 'Gorée avec Idy : trois heures d’histoire, du ferry au dernier café. Une belle journée et un guide remarquable.', 5],
 ['Jean-Marc Lefèvre', 'Lyon', 'Delta du Saloum', 'Le Saloum au coucher du soleil, en pirogue. Guide aux petits soins et journée inoubliable.', 5],
 ['Sarah Mitchell', 'Londres', 'Lac Rose', 'Réponse rapide et excursion parfaitement organisée. Le Lac Rose et les dunes valent vraiment la journée.', 5],
 ['Moussa Ndiaye', 'Saint-Louis', 'Saint-Louis', 'Le guide a adapté le rythme et le parcours pour mes parents. Très belle découverte de la ville.', 4],
 ['Elena Rossi', 'Milan', 'Lompoul', 'Nuit sous les étoiles et dîner aux lanternes. Tout était conforme à la description.', 5],
 ['Cheikh Fall', 'Thiès', 'Réserve de Bandia', 'Safari avec mes enfants : guide ponctuel, véhicule confortable et de beaux souvenirs.', 5],
];
@endphp
<main class="pt-28 md:pt-32 pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-5 md:px-12">
    <header class="max-w-3xl mb-10 md:mb-14"><p class="eyebrow">Avis voyageurs</p><h1 class="display text-[clamp(36px,5vw,58px)]">Les souvenirs racontés par nos voyageurs.</h1><p class="sec-sub text-base">Chaque retour nous aide à faire grandir des excursions plus attentives et plus agréables.</p></header>
    <div class="grid gap-8 lg:grid-cols-[320px_1fr] lg:gap-10 items-start">
      <section class="rate-card"><div class="rate-big">{{ number_format($statistiques['note_moyenne'], 1, ',', ' ') }}</div><div class="stars" aria-label="Note moyenne sur cinq">@for ($i = 0; $i < 5; $i++)<svg class="ic st"><use href="#i-star"/></svg>@endfor</div><p>{{ number_format($statistiques['avis'], 0, ',', ' ') }} avis cumulés</p>@foreach ($statistiques['categories'] as $categorie)<div class="bar"><span>{{ $categorie['nom_court'] }}</span><span class="track"><i style="--w:{{ $categorie['largeur'] }}%"></i></span><span class="num">{{ number_format($categorie['note'], 1, ',', ' ') }}</span></div>@endforeach<a class="btn btn-p w-full mt-5" href="{{ route('excursions.index') }}">Choisir une excursion</a></section>
      <div class="grid gap-4 md:grid-cols-2">
        @foreach ($retours as [$nom, $ville, $lieu, $texte, $note])
          <article class="rcard"><header><span class="ravatar">{{ collect(explode(' ', $nom))->map(fn ($mot) => mb_substr($mot, 0, 1))->take(2)->implode('') }}</span><span><b>{{ $nom }}</b><small>{{ $ville }}</small></span><span class="stars" aria-label="{{ $note }} sur 5">@for ($i = 0; $i < 5; $i++)<svg class="ic st {{ $i >= $note ? 'off' : '' }}"><use href="#i-star"/></svg>@endfor</span></header><p>{{ $texte }}</p><span class="rtag">{{ $lieu }}</span></article>
        @endforeach
      </div>
    </div>
  </div>
</main>
@endsection
