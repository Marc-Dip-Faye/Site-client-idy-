@extends('layouts.admin')

@section('admin_nav', 'dashboard')
@section('title', 'Tableau de bord — Baobab Free Life Travel')

@section('content')
<!-- Bandeau d'accueil premium -->
<section class="admin-hero mb-6">
  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
    <div class="min-w-0">
      <div class="flex items-center gap-2 flex-wrap mb-3">
        <span class="admin-hero-pill">
          <span class="w-2 h-2 rounded-full bg-[#68D391]"></span>
          Espace guide actif
        </span>
        <span class="text-[12px] text-white/60 capitalize">{{ now()->locale('fr')->translatedFormat('l j F Y') }}</span>
      </div>
      <h1 class="font-serif text-[clamp(28px,4.8vw,40px)] font-normal leading-[1.08] tracking-[-.02em] text-mist">
        Bonjour {{ auth()->user()->name }}, prêt pour les prochaines sorties ?
      </h1>
      <p class="text-[14px] text-white/72 mt-2 max-w-[54ch]">
        @if ($kpis['demandes_en_attente'] > 0)
          Vous avez <b class="text-mist">{{ $kpis['demandes_en_attente'] }} demande{{ $kpis['demandes_en_attente'] > 1 ? 's' : '' }} en attente</b> à confirmer et <b class="text-mist">{{ $kpis['excursions_actives'] }} excursion{{ $kpis['excursions_actives'] > 1 ? 's' : '' }}</b> en ligne.
        @else
          Toutes vos demandes sont à jour. Vous avez <b class="text-mist">{{ $kpis['excursions_actives'] }} excursion{{ $kpis['excursions_actives'] > 1 ? 's' : '' }}</b> et <b class="text-mist">{{ $kpis['galerie_total'] }} photos</b> visibles sur le site.
        @endif
      </p>
    </div>

    <div class="flex flex-wrap gap-2 shrink-0">
      <a href="{{ route('admin.excursions.create') }}" class="btn btn-clay btn-s"><svg class="ic"><use href="#i-plus"/></svg>Nouvelle excursion</a>
      <a href="{{ route('admin.galerie.index') }}" class="btn btn-s !bg-white/12 !text-mist !border !border-white/16 hover:!bg-white/20"><svg class="ic"><use href="#i-photo"/></svg>Photos</a>
      <a href="{{ route('admin.destinations.create') }}" class="btn btn-s !bg-white/10 !text-mist !border !border-white/14 hover:!bg-white/18"><svg class="ic"><use href="#i-pin"/></svg>Lieu</a>
    </div>
  </div>
</section>

@if ($kpis['demandes_non_lues'] > 0)
  <a href="{{ route('admin.reservations.index', ['statut' => 'non_lues']) }}" class="mb-6 flex items-center justify-between gap-3 rounded-[20px] bg-gradient-to-r from-[#FDF2E9] to-white border border-clay/35 px-4 py-3.5 text-ink shadow-[0_6px_20px_rgba(169,85,59,0.08)] hover:border-clay transition">
    <span class="flex items-center gap-3.5">
      <span class="w-10 h-10 rounded-[14px] bg-clay text-white grid place-items-center shrink-0 shadow-[0_6px_14px_rgba(169,85,59,0.3)]"><svg class="ic !w-5 !h-5"><use href="#i-bell"/></svg></span>
      <span>
        <b class="block text-[14.5px]">{{ $kpis['demandes_non_lues'] }} nouvelle{{ $kpis['demandes_non_lues'] > 1 ? 's' : '' }} demande{{ $kpis['demandes_non_lues'] > 1 ? 's' : '' }} reçue{{ $kpis['demandes_non_lues'] > 1 ? 's' : '' }}</b>
        <small class="text-[12.5px] text-soft">Ouvrir pour consulter les coordonnées et confirmer sur WhatsApp.</small>
      </span>
    </span>
    <span class="btn btn-clay !h-8 !px-3 !text-[12px] shrink-0 hidden sm:inline-flex">Voir <svg class="ic !w-3.5 !h-3.5"><use href="#i-arrow"/></svg></span>
  </a>
@endif

<!-- KPIs -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 md:gap-4 mb-7">
  <a href="{{ route('admin.reservations.index', ['statut' => 'en_attente']) }}" class="admin-kpi group">
    <div class="flex items-center justify-between">
      <span class="admin-kpi-icon bg-[#FDF1E8] text-clay"><svg class="ic"><use href="#i-ticket"/></svg></span>
      <svg class="ic !w-4 !h-4 text-faint group-hover:text-clay transition"><use href="#i-arrow"/></svg>
    </div>
    <b class="num">{{ $kpis['demandes_en_attente'] }}</b>
    <small>Demandes en attente</small>
  </a>

  <a href="{{ route('admin.excursions.index') }}" class="admin-kpi group">
    <div class="flex items-center justify-between">
      <span class="admin-kpi-icon bg-[#E7F2EF] text-sea"><svg class="ic"><use href="#i-compass"/></svg></span>
      <svg class="ic !w-4 !h-4 text-faint group-hover:text-sea transition"><use href="#i-arrow"/></svg>
    </div>
    <b class="num">{{ $kpis['excursions_actives'] }}<span class="text-[16px] text-faint font-normal"> / {{ $kpis['excursions_total'] }}</span></b>
    <small>Excursions publiées</small>
  </a>

  <a href="{{ route('admin.galerie.index') }}" class="admin-kpi group">
    <div class="flex items-center justify-between">
      <span class="admin-kpi-icon bg-[#F2EDE4] text-ink"><svg class="ic"><use href="#i-photo"/></svg></span>
      <svg class="ic !w-4 !h-4 text-faint group-hover:text-ink transition"><use href="#i-arrow"/></svg>
    </div>
    <b class="num">{{ $kpis['galerie_total'] }}</b>
    <small>Photos en galerie</small>
  </a>

  <a href="{{ route('admin.avis.index') }}" class="admin-kpi group">
    <div class="flex items-center justify-between">
      <span class="admin-kpi-icon bg-[#FEF6E4] text-sun"><svg class="ic st"><use href="#i-star"/></svg></span>
      <svg class="ic !w-4 !h-4 text-faint group-hover:text-sun transition"><use href="#i-arrow"/></svg>
    </div>
    <b class="num">{{ number_format($kpis['note_moyenne'], 1, ',', ' ') }}<span class="text-[15px] text-faint font-normal"> ({{ $kpis['avis_publies'] }})</span></b>
    <small>Note publique moyenne</small>
  </a>
</div>

<div class="grid gap-6 lg:grid-cols-[1.3fr_.9fr] items-start">
  <!-- Dernières demandes -->
  <section class="admin-card p-5 md:p-6">
    <div class="flex items-center justify-between gap-3 pb-4 mb-2 border-b border-line">
      <div>
        <p class="eyebrow">Boîte de réception</p>
        <h2 class="font-serif text-[23px] leading-tight">Dernières demandes</h2>
      </div>
      <a href="{{ route('admin.reservations.index') }}" class="linkmore">Tout voir <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>

    @forelse ($dernieresDemandes as $demande)
      @php
        $initiales = collect(preg_split('/\s+/', trim($demande->nom)) ?: [])
            ->take(2)
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
            ->implode('');
      @endphp
      <div class="py-3.5 border-b border-line/80 last:border-b-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-start gap-3 min-w-0">
          <span class="admin-avatar {{ $demande->estNouvelle() ? 'admin-avatar-warm' : '' }}">{{ $initiales ?: 'V' }}</span>
          <div class="min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              @if ($demande->estNouvelle())
                <span class="px-2 py-0.5 rounded-full bg-clay text-white text-[10px] font-bold uppercase tracking-[.04em]">Nouvelle</span>
              @endif
              <a href="{{ route('admin.reservations.show', $demande) }}" class="text-[14.5px] font-bold text-ink hover:text-clay">{{ $demande->nom }}</a>
              <span class="status-pill status-{{ $demande->statut->value }}">{{ $demande->statut->label() }}</span>
            </div>
            <p class="text-[13px] text-soft mt-0.5 truncate">
              <b class="text-sea font-semibold">{{ $demande->excursion?->nom ?? 'Excursion' }}</b> · {{ $demande->date_excursion->format('d/m/Y') }} · {{ $demande->voyageurs }} pers.
            </p>
            <p class="text-[12px] text-faint mt-0.5 truncate">{{ $demande->whatsapp }}@if ($demande->email) · {{ $demande->email }}@endif</p>
          </div>
        </div>
        <div class="flex items-center gap-1.5 shrink-0 pl-[52px] sm:pl-0">
          @if ($demande->statut === \App\Enums\StatutReservation::EnAttente)
            <form method="POST" action="{{ route('admin.reservations.statut', $demande) }}">
              @csrf @method('PATCH')
              <input type="hidden" name="statut" value="confirmee">
              <input type="hidden" name="canal" value="whatsapp">
              <button type="submit" class="btn btn-wa !h-8 !px-3 !text-[12px]">Confirmer</button>
            </form>
          @endif
          <a href="{{ route('admin.reservations.show', $demande) }}" class="btn btn-ghost !h-8 !px-3 !text-[12px]">Détails</a>
        </div>
      </div>
    @empty
      <div class="py-10 text-center">
        <p class="font-serif text-[19px] text-ink">Aucune demande pour l’instant</p>
        <p class="text-[13.5px] text-faint mt-1">Les nouvelles réservations s’afficheront ici automatiquement.</p>
      </div>
    @endforelse
  </section>

  <!-- Derniers avis du public -->
  <section class="admin-card p-5 md:p-6">
    <div class="flex items-center justify-between gap-3 pb-4 mb-2 border-b border-line">
      <div>
        <p class="eyebrow">Retours voyageurs</p>
        <h2 class="font-serif text-[23px] leading-tight">Derniers avis publics</h2>
      </div>
      <a href="{{ route('admin.avis.index') }}" class="linkmore">Modérer <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>

    @forelse ($derniersAvis as $item)
      @php
        $initialesAvis = collect(preg_split('/\s+/', trim($item->nom)) ?: [])
            ->take(2)
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
            ->implode('');
      @endphp
      <div class="py-3.5 border-b border-line/80 last:border-b-0">
        <div class="flex items-center gap-2.5">
          <span class="w-8 h-8 rounded-[11px] bg-mist2 text-sea font-bold text-[11.5px] grid place-items-center shrink-0">{{ $initialesAvis ?: 'A' }}</span>
          <div class="min-w-0 flex-1">
            <b class="text-[13.5px] text-ink block truncate leading-tight">{{ $item->nom }}</b>
            <small class="text-[11.5px] text-sea font-medium block truncate">{{ $item->excursion?->nom ?? 'Sénégal' }}</small>
          </div>
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FEF6E4] text-sun text-[11.5px] font-bold shrink-0">★ {{ $item->note }}/5</span>
        </div>
        <p class="text-[13px] text-soft mt-2 leading-relaxed line-clamp-2 pl-[42px]">« {{ $item->commentaire }} »</p>
      </div>
    @empty
      <div class="py-10 text-center">
        <p class="font-serif text-[19px] text-ink">Aucun avis public</p>
        <p class="text-[13.5px] text-faint mt-1">Les notes laissées sur le site apparaîtront ici.</p>
      </div>
    @endforelse
  </section>
</div>
@endsection
