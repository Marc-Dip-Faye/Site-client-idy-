@extends('layouts.admin')

@section('admin_nav', 'reservations')
@section('title', 'Demandes de réservation — Baobab Free Life Travel')

@section('content')
<div class="admin-page-head">
  <div>
    <p class="eyebrow">Boîte de réception</p>
    <div class="flex items-center gap-3 flex-wrap">
      <h1 class="display text-[clamp(28px,5vw,38px)]">Demandes de sortie</h1>
      <span class="px-3 py-1 rounded-full bg-white border border-line text-[12px] font-semibold text-soft">{{ $total }} au total</span>
    </div>
  </div>
  @if ($nonLues > 0)
    <form method="POST" action="{{ route('admin.reservations.marquer-lues') }}">
      @csrf
      <button type="submit" class="btn btn-ghost btn-s"><svg class="ic"><use href="#i-check"/></svg>Tout marquer comme lu ({{ $nonLues }})</button>
    </form>
  @endif
</div>

<form method="GET" action="{{ route('admin.reservations.index') }}" class="admin-toolbar flex flex-col gap-3 mb-6">
  <label class="searchbox !bg-mist/70">
    <svg class="ic"><use href="#i-search"/></svg>
    <input type="search" name="q" value="{{ $q }}" placeholder="Rechercher par nom, téléphone, email, lieu, excursion ou référence…">
  </label>
  <div class="chiprow flex flex-nowrap overflow-x-auto gap-2 pb-0.5">
    <a href="{{ route('admin.reservations.index', array_filter(['q' => $q])) }}" class="chip {{ $statut === '' ? 'active' : '' }}">Toutes ({{ $total }})</a>
    @if ($nonLues > 0)
      <a href="{{ route('admin.reservations.index', array_filter(['q' => $q, 'statut' => 'non_lues'])) }}" class="chip {{ $statut === 'non_lues' ? 'active' : '' }}">Nouvelles ({{ $nonLues }})</a>
    @endif
    <a href="{{ route('admin.reservations.index', array_filter(['q' => $q, 'statut' => 'en_attente'])) }}" class="chip {{ $statut === 'en_attente' ? 'active' : '' }}">En attente ({{ $comptes['en_attente'] ?? 0 }})</a>
    <a href="{{ route('admin.reservations.index', array_filter(['q' => $q, 'statut' => 'confirmee'])) }}" class="chip {{ $statut === 'confirmee' ? 'active' : '' }}">Confirmées ({{ $comptes['confirmee'] ?? 0 }})</a>
    <a href="{{ route('admin.reservations.index', array_filter(['q' => $q, 'statut' => 'annulee'])) }}" class="chip {{ $statut === 'annulee' ? 'active' : '' }}">Annulées ({{ $comptes['annulee'] ?? 0 }})</a>
  </div>
</form>

<div class="grid gap-4">
  @forelse ($reservations as $res)
    @php
      $waClient = preg_replace('/\D/', '', (string) $res->whatsapp);
      $estConfirmee = $res->statut === \App\Enums\StatutReservation::Confirmee;
      $canalLabel = match ($res->canal_confirmation) {
          'email_whatsapp' => 'Email + WhatsApp',
          'email' => 'Email',
          'whatsapp' => 'WhatsApp',
          default => null,
      };
      $msgReponse = $estConfirmee
          ? rawurlencode('Bonjour '.$res->nom.', c’est Idrisse (Baobab Free Life Travel) ! Bonne nouvelle : votre sortie '.($res->excursion?->nom ?? 'au Sénégal').' le '.$res->date_excursion->format('d/m/Y').' ('.$res->voyageurs.' pers., réf. '.$res->reference.') est CONFIRMÉE.'.(filled($res->message_confirmation) ? ' '.$res->message_confirmation : ''))
          : rawurlencode('Bonjour '.$res->nom.', c’est Idrisse (Baobab Free Life Travel) ! Merci pour votre demande ('.$res->reference.') pour '.($res->excursion?->nom ?? 'votre excursion').' le '.$res->date_excursion->format('d/m/Y').' ('.$res->voyageurs.' pers.). ');
      $initiales = collect(preg_split('/\s+/', trim($res->nom)) ?: [])
          ->take(2)
          ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
          ->implode('');
    @endphp
    <article class="admin-card admin-card-hover p-4 md:p-5 {{ $res->estNouvelle() ? '!border-clay/60 ring-1 ring-clay/20' : '' }}">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex items-start gap-3 min-w-0">
          <span class="admin-avatar {{ $res->estNouvelle() ? 'admin-avatar-warm' : '' }}">{{ $initiales ?: 'V' }}</span>
          <div class="min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              @if ($res->estNouvelle())
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-clay text-white text-[10px] font-bold uppercase tracking-[.05em]">Nouvelle</span>
              @endif
              <a href="{{ route('admin.reservations.show', $res) }}" class="text-[16.5px] font-bold text-ink hover:text-clay transition">{{ $res->nom }}</a>
              <span class="status-pill status-{{ $res->statut->value }}">{{ $res->statut->label() }}{{ $estConfirmee && $canalLabel ? ' · '.$canalLabel : '' }}</span>
            </div>
            <p class="text-[12px] text-faint mt-0.5">{{ $res->reference }} · Reçue le {{ $res->created_at?->format('d/m/Y à H:i') }}</p>
          </div>
        </div>
        <span class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-sea bg-[#E7F2EF] px-3 py-1.5 rounded-full">
          <svg class="ic !w-3.5 !h-3.5"><use href="#i-compass"/></svg>
          {{ $res->excursion?->nom ?? 'Excursion' }}
        </span>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-4 text-[13px] bg-mist/90 rounded-[16px] p-3.5 border border-line/90">
        <div>
          <small class="text-faint block text-[10.5px] uppercase tracking-[.06em] font-semibold">Date souhaitée</small>
          <b class="text-ink mt-0.5 block">{{ $res->date_excursion->format('d/m/Y') }}</b>
        </div>
        <div>
          <small class="text-faint block text-[10.5px] uppercase tracking-[.06em] font-semibold">Voyageurs</small>
          <b class="text-ink mt-0.5 block">{{ $res->voyageurs }} personne{{ $res->voyageurs > 1 ? 's' : '' }}</b>
        </div>
        <div>
          <small class="text-faint block text-[10.5px] uppercase tracking-[.06em] font-semibold">Téléphone / WhatsApp</small>
          @if ($waClient)
            <a href="tel:+{{ $waClient }}" class="font-semibold text-sea hover:text-clay mt-0.5 inline-block">{{ $res->whatsapp }}</a>
          @else
            <b class="mt-0.5 block">{{ $res->whatsapp }}</b>
          @endif
        </div>
        <div>
          <small class="text-faint block text-[10.5px] uppercase tracking-[.06em] font-semibold">Email</small>
          @if ($res->email)
            <a href="mailto:{{ $res->email }}" class="font-semibold text-sea hover:text-clay break-all mt-0.5 inline-block">{{ $res->email }}</a>
          @else
            <span class="text-faint mt-0.5 block">—</span>
          @endif
        </div>
        @if ($res->lieu_depart)
          <div class="sm:col-span-2 lg:col-span-4 pt-2 border-t border-line/70">
            <small class="text-faint block text-[10.5px] uppercase tracking-[.06em] font-semibold">Lieu de prise en charge</small>
            <b class="text-ink mt-0.5 block">{{ $res->lieu_depart }}</b>
          </div>
        @endif
      </div>

      @if ($res->message)
        <p class="text-[13.5px] text-soft mt-3 bg-[#F7F3EC] border border-line/60 rounded-[14px] px-3.5 py-2.5 line-clamp-3 leading-relaxed">« {{ $res->message }} »</p>
      @endif

      <div class="flex flex-wrap items-center gap-2 mt-4 pt-3.5 border-t border-line">
        <a href="{{ route('admin.reservations.show', $res) }}" class="btn btn-p !h-9 !px-4 !text-[12.5px]">Voir tous les détails</a>
        @if ($waClient)
          <a href="https://wa.me/{{ $waClient }}?text={{ $msgReponse }}" target="_blank" rel="noopener" class="btn btn-wa !h-9 !px-3.5 !text-[12.5px]"><svg class="ic !w-4 !h-4"><use href="#i-wa"/></svg>WhatsApp</a>
        @endif
        @if ($res->email)
          <a href="mailto:{{ $res->email }}" class="btn btn-ghost !h-9 !px-3 !text-[12.5px]"><svg class="ic !w-4 !h-4"><use href="#i-mail"/></svg>Email</a>
        @endif
        @if ($res->statut !== \App\Enums\StatutReservation::Confirmee)
          <form method="POST" action="{{ route('admin.reservations.statut', $res) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="statut" value="confirmee">
            <input type="hidden" name="canal" value="whatsapp">
            <button type="submit" class="btn btn-ghost !h-9 !px-3 !text-[12.5px] !text-ok !border-ok/30 hover:!bg-[#EFF6F2]">
              <svg class="ic !w-4 !h-4"><use href="#i-check"/></svg>Confirmer (WhatsApp)
            </button>
          </form>
        @endif
        <form method="POST" action="{{ route('admin.reservations.destroy', $res) }}" class="ml-auto" onsubmit="return confirm('Supprimer cette demande ?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-ghost !h-9 !px-2.5 !text-coral" aria-label="Supprimer"><svg class="ic !w-4 !h-4"><use href="#i-trash"/></svg></button>
        </form>
      </div>
    </article>
  @empty
    <div class="empty">
      <svg class="ic"><use href="#i-ticket"/></svg>
      <h3>Aucune demande trouvée</h3>
      <p>Dès qu’un voyageur envoie une demande de sortie, tous ses détails apparaissent ici.</p>
    </div>
  @endforelse
</div>

@if ($reservations->hasPages())
  <div class="mt-6">{{ $reservations->links('partials.excursions.pagination') }}</div>
@endif
@endsection
