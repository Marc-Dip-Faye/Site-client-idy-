@extends('layouts.admin')

@section('admin_nav', 'avis')
@section('title', 'Avis du public — Baobab Free Life Travel')

@section('content')
<div class="admin-page-head">
  <div>
    <p class="eyebrow">Notes publiques</p>
    <div class="flex items-center gap-3 flex-wrap">
      <h1 class="display text-[clamp(28px,5vw,38px)]">Avis des voyageurs</h1>
      <span class="px-3 py-1 rounded-full bg-white border border-line text-[12px] font-semibold text-soft">{{ $avis->total() }} avis</span>
    </div>
    <p class="text-[14px] text-soft mt-1.5">Les notes sont déposées par les visiteurs. Masquer ou supprimer un avis recalcule immédiatement la moyenne de l’excursion.</p>
  </div>
  <div class="admin-toolbar !p-1.5 flex gap-1.5 self-start sm:self-auto">
    <a href="{{ route('admin.avis.index') }}" class="chip {{ $filtre === '' ? 'active' : '' }}">Tous</a>
    <a href="{{ route('admin.avis.index', ['filtre' => 'publies']) }}" class="chip {{ $filtre === 'publies' ? 'active' : '' }}">Publiés</a>
    <a href="{{ route('admin.avis.index', ['filtre' => 'masques']) }}" class="chip {{ $filtre === 'masques' ? 'active' : '' }}">Masqués</a>
  </div>
</div>

<div class="grid gap-4">
  @forelse ($avis as $item)
    @php
      $initiales = collect(preg_split('/\s+/', trim($item->nom)) ?: [])
          ->take(2)
          ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
          ->implode('');
    @endphp
    <article class="admin-card admin-card-hover p-4 md:p-5 flex flex-col gap-3.5">
      <div class="flex items-start justify-between gap-3 flex-wrap">
        <div class="flex items-start gap-3">
          <span class="admin-avatar">{{ $initiales ?: 'A' }}</span>
          <div>
            <div class="flex items-center gap-2 flex-wrap">
              <b class="text-[15.5px] text-ink">{{ $item->nom }}</b>
              @if ($item->ville)<span class="text-[12.5px] text-faint">· {{ $item->ville }}</span>@endif
              <span class="status-pill {{ $item->publie ? 'status-confirmee' : 'status-annulee' }}">{{ $item->publie ? 'Publié' : 'Masqué' }}</span>
            </div>
            <p class="text-[12.5px] text-sea font-semibold mt-0.5">{{ $item->excursion?->nom ?? 'Avis général' }} <span class="text-faint font-normal">· {{ $item->created_at?->format('d/m/Y') }}</span></p>
          </div>
        </div>

        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF6E4] border border-[#F3DFB4]">
          <span class="flex items-center gap-0.5 text-sun" aria-label="{{ $item->note }} sur 5">
            @for ($i = 1; $i <= 5; $i++)
              <svg class="ic !w-3.5 !h-3.5 {{ $i <= $item->note ? 'st' : '!text-[#DDD5C7]' }}"><use href="#i-star"/></svg>
            @endfor
          </span>
          <b class="text-[12px] text-sun">{{ $item->note }}/5</b>
        </div>
      </div>

      <p class="text-[14.5px] text-soft leading-relaxed bg-[#F7F3EC] border border-line/60 rounded-[14px] px-4 py-3">« {{ $item->commentaire }} »</p>

      <div class="flex items-center gap-2 pt-2 border-t border-line">
        <form method="POST" action="{{ route('admin.avis.toggle', $item) }}">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-ghost !h-9 !px-3.5 !text-[12.5px]">{{ $item->publie ? 'Masquer sur le site' : 'Publier sur le site' }}</button>
        </form>
        <form method="POST" action="{{ route('admin.avis.destroy', $item) }}" class="ml-auto" onsubmit="return confirm('Supprimer cet avis ?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-ghost !h-9 !px-3 !text-coral" aria-label="Supprimer"><svg class="ic !w-4 !h-4"><use href="#i-trash"/></svg></button>
        </form>
      </div>
    </article>
  @empty
    <div class="empty">
      <svg class="ic"><use href="#i-star"/></svg>
      <h3>Aucun avis pour le moment</h3>
      <p>Les voyageurs peuvent déposer leurs notes et témoignages sur la page Avis et sur chaque fiche excursion.</p>
    </div>
  @endforelse
</div>

@if ($avis->hasPages())
  <div class="mt-6">{{ $avis->links('partials.excursions.pagination') }}</div>
@endif
@endsection
