@extends('layouts.admin')

@php
    $waClient = preg_replace('/\D/', '', (string) $reservation->whatsapp);
    $dateFr = $reservation->date_excursion->format('d/m/Y');
    $nomExcursion = $reservation->excursion?->nom ?? 'votre excursion';
    $msgReponse = rawurlencode('Bonjour '.$reservation->nom.', c’est Idrisse (Baobab Free Life Travel) ! J’ai bien reçu votre demande ('.$reservation->reference.') pour '.$nomExcursion.' le '.$dateFr.' ('.$reservation->voyageurs.' pers.). ');
    $sujetMail = rawurlencode('Votre demande de sortie : '.$nomExcursion.' ('.$reservation->reference.')');
    $corpsMail = rawurlencode("Bonjour {$reservation->nom},\n\nMerci pour votre demande concernant {$nomExcursion} le {$dateFr} pour {$reservation->voyageurs} voyageur(s) (réf. {$reservation->reference}).\n\nBien cordialement,\nIdrisse — Baobab Free Life Travel");
    $libelleCanal = match ($reservation->canal_confirmation) {
        'email_whatsapp' => 'Email + WhatsApp',
        'email' => 'Email',
        'whatsapp' => 'WhatsApp',
        default => null,
    };
    $estConfirmee = $reservation->statut === \App\Enums\StatutReservation::Confirmee;
    $estAnnulee = $reservation->statut === \App\Enums\StatutReservation::Annulee;
@endphp

@section('admin_nav', 'reservations')
@section('title', 'Demande '.$reservation->reference.' — Baobab Free Life Travel')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
  <div>
    <a href="{{ route('admin.reservations.index') }}" class="text-[13px] font-semibold text-sea hover:text-clay">← Retour aux demandes</a>
    <div class="flex items-center gap-2.5 flex-wrap mt-1">
      <h1 class="display text-[clamp(26px,5vw,36px)]">Demande de {{ $reservation->nom }}</h1>
      <span class="status-pill status-{{ $reservation->statut->value }}">{{ $reservation->statut->label() }}</span>
    </div>
    <p class="text-[13px] text-faint mt-1">
      Référence <b class="text-ink">{{ $reservation->reference }}</b> · Reçue le {{ $reservation->created_at?->format('d/m/Y à H:i') }} ({{ $reservation->created_at?->diffForHumans() }})
    </p>
  </div>
  <button type="button" class="ok-ref-btn !m-0 self-start sm:self-auto" data-copy="{{ $reservation->reference }}">
    <span>{{ $reservation->reference }}</span>
    <svg class="ic"><use href="#i-copy"/></svg>
  </button>
</div>

<!-- Actions rapides de discussion directe -->
<div class="bg-white border border-line rounded-[20px] p-4 mb-5 flex flex-wrap items-center gap-2 shadow-[0_4px_16px_rgba(23,38,47,0.035)]">
  @if ($waClient)
    <a href="https://wa.me/{{ $waClient }}?text={{ $msgReponse }}" target="_blank" rel="noopener" class="btn btn-wa btn-s"><svg class="ic"><use href="#i-wa"/></svg>Discuter sur WhatsApp</a>
    <a href="tel:+{{ $waClient }}" class="btn btn-ghost btn-s"><svg class="ic"><use href="#i-phone"/></svg>Appeler</a>
  @endif
  @if ($reservation->email)
    <a href="mailto:{{ $reservation->email }}?subject={{ $sujetMail }}&body={{ $corpsMail }}" class="btn btn-ghost btn-s"><svg class="ic"><use href="#i-mail"/></svg>Écrire un email</a>
  @endif
  @if ($estConfirmee || $estAnnulee)
    <form method="POST" action="{{ route('admin.reservations.statut', $reservation) }}" class="sm:ml-auto">
      @csrf @method('PATCH')
      <input type="hidden" name="statut" value="en_attente">
      <button type="submit" class="btn btn-ghost btn-s">Remettre en attente</button>
    </form>
  @endif
</div>

<!-- Bloc dédié : Confirmation par WhatsApp (message prédéfini) -->
<section class="formcard !p-5 mb-5 {{ $estConfirmee ? '!border-ok/35' : '' }}">
  <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
    <div>
      <p class="eyebrow">{{ $estConfirmee ? 'Sortie confirmée' : 'Action du guide' }}</p>
      <h2 class="font-serif text-[22px] leading-tight">
        {{ $estConfirmee ? 'Confirmation prête pour le voyageur' : 'Confirmer la sortie via WhatsApp' }}
      </h2>
    </div>
    @if ($estConfirmee)
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EFF6F2] text-ok text-[12px] font-semibold">
        <svg class="ic !w-4 !h-4"><use href="#i-check"/></svg>
        Confirmée{{ $reservation->confirmee_le ? ' le '.$reservation->confirmee_le->format('d/m/Y à H:i') : '' }}{{ $libelleCanal ? ' · '.$libelleCanal : '' }}
      </span>
    @endif
  </div>

  @if ($estConfirmee)
    @if (filled($reservation->message_confirmation))
      <div class="p-3.5 rounded-[14px] bg-[#EFF6F2]/70 border border-ok/20 mb-4 text-[13.5px] text-ink">
        <small class="text-[11px] uppercase tracking-[.08em] text-ok font-semibold block mb-1">Précision ajoutée par Idrisse</small>
        <p class="whitespace-pre-line">{{ $reservation->message_confirmation }}</p>
      </div>
    @endif

    <div class="flex flex-wrap items-center gap-2.5 mb-3">
      @if ($whatsappConfirmationUrl !== '')
        <a href="{{ $whatsappConfirmationUrl }}" target="_blank" rel="noopener" class="btn btn-wa btn-s">
          <svg class="ic"><use href="#i-wa"/></svg>Envoyer le message de confirmation sur WhatsApp
        </a>
      @endif
      @if ($mailtoConfirmationUrl !== '')
        <a href="{{ $mailtoConfirmationUrl }}" class="btn btn-ghost btn-s">
          <svg class="ic"><use href="#i-mail"/></svg>Ouvrir dans ma boîte mail
        </a>
      @endif
    </div>

    <details class="mt-3 pt-3 border-t border-line">
      <summary class="text-[13px] font-semibold text-sea cursor-pointer select-none hover:text-clay">
        Modifier la précision du message de confirmation
      </summary>
      <form method="POST" action="{{ route('admin.reservations.statut', $reservation) }}" class="mt-3.5 space-y-3">
        @csrf @method('PATCH')
        <input type="hidden" name="statut" value="confirmee">
        <div class="field !mb-0">
          <label for="message_confirmation">Précision à inclure dans le message WhatsApp (facultatif)</label>
          <textarea id="message_confirmation" name="message_confirmation" class="!h-[92px]" placeholder="Ex. Rendez-vous à 8h30 devant la réception de votre hôtel. Tarif convenu : 45 000 FCFA.">{{ old('message_confirmation', $reservation->message_confirmation) }}</textarea>
        </div>
        <div class="flex flex-wrap gap-2">
          <button type="submit" name="canal" value="whatsapp" class="btn btn-wa btn-s"><svg class="ic"><use href="#i-wa"/></svg>Mettre à jour le message WhatsApp</button>
          @if ($reservation->email && $emailAutoActif)
            <button type="submit" name="canal" value="email_whatsapp" class="btn btn-ghost btn-s"><svg class="ic"><use href="#i-mail"/></svg>Renvoyer aussi par Email</button>
          @endif
        </div>
      </form>
    </details>
  @else
    <p class="text-[13.5px] text-soft mb-3.5">
      Ajoutez si besoin une précision pour <b>{{ $reservation->nom }}</b> (heure de départ, tarif, lieu de rendez-vous), puis validez : le message WhatsApp prédéfini sera prêt à être envoyé en 1 clic.
    </p>

    <div class="admin-wa-preview mb-4">
      <small class="text-[10.5px] uppercase tracking-[.08em] text-[#1D6B44] font-bold block mb-1">Aperçu du message WhatsApp prédéfini</small>
      <p>
        Bonjour {{ $reservation->nom }}, c’est Idrisse (Baobab Free Life Travel) ! Bonne nouvelle : votre sortie est <b>CONFIRMÉE</b>.<br>
        Excursion : {{ $nomExcursion }} · Date : {{ $dateFr }} · {{ $reservation->voyageurs }} pers. · Réf. {{ $reservation->reference }}
      </p>
    </div>

    <form method="POST" action="{{ route('admin.reservations.statut', $reservation) }}" class="space-y-3.5">
      @csrf @method('PATCH')
      <input type="hidden" name="statut" value="confirmee">
      <div class="field !mb-0">
        <label for="message_confirmation">Précision d’Idrisse à ajouter au message (facultatif)</label>
        <textarea id="message_confirmation" name="message_confirmation" class="!h-[92px]" placeholder="Ex. Rendez-vous à 8h30 devant votre hôtel à Saly. Tarif : 45 000 FCFA pour le groupe, voiture climatisée incluse.">{{ old('message_confirmation', $reservation->message_confirmation) }}</textarea>
      </div>

      <div class="flex flex-wrap gap-2">
        <button type="submit" name="canal" value="whatsapp" class="btn btn-wa btn-s">
          <svg class="ic"><use href="#i-wa"/></svg>Confirmer & préparer le message WhatsApp
        </button>
        @if ($reservation->email && $emailAutoActif)
          <button type="submit" name="canal" value="email_whatsapp" class="btn btn-p btn-s">
            <svg class="ic"><use href="#i-mail"/></svg>Confirmer par Email + WhatsApp
          </button>
        @elseif ($mailtoConfirmationUrl !== '')
          <a href="{{ $mailtoConfirmationUrl }}" class="btn btn-ghost btn-s">
            <svg class="ic"><use href="#i-mail"/></svg>Ouvrir dans ma boîte mail
          </a>
        @endif
      </div>
    </form>
  @endif

  @if (! $estAnnulee)
    <details class="mt-4 pt-3.5 border-t border-line">
      <summary class="text-[13px] font-semibold text-coral cursor-pointer select-none">
        Impossible d’assurer cette date ? Annuler la demande
      </summary>
      <form method="POST" action="{{ route('admin.reservations.statut', $reservation) }}" class="mt-3 space-y-3">
        @csrf @method('PATCH')
        <input type="hidden" name="statut" value="annulee">
        <div class="field !mb-0">
          <label for="motif_annulation">Message ou autre date proposée (facultatif)</label>
          <textarea id="motif_annulation" name="message_confirmation" class="!h-[80px]" placeholder="Ex. Je suis déjà pris ce jour-là, mais je suis libre le lendemain si cela vous convient."></textarea>
        </div>
        @if ($reservation->email && $emailAutoActif)
          <input type="hidden" name="notifier_email" value="0">
          <label class="inline-flex items-center gap-2 text-[13px] text-ink cursor-pointer">
            <input type="checkbox" name="notifier_email" value="1" checked class="w-4 h-4 accent-sea">
            <span>Prévenir {{ $reservation->nom }} par email ({{ $reservation->email }})</span>
          </label>
        @endif
        <div>
          <button type="submit" class="btn btn-ghost btn-s !text-coral !border-coral/35" onclick="return confirm('Confirmer l’annulation de cette demande ?')">
            Annuler la demande
          </button>
        </div>
      </form>
    </details>
  @endif
</section>

<div class="grid gap-5 lg:grid-cols-[1.2fr_.8fr] items-start">
  <div class="space-y-5">
    <!-- Coordonnées du voyageur -->
    <section class="formcard !p-5">
      <p class="eyebrow">Voyageur</p>
      <h2 class="font-serif text-[22px] mb-4">Coordonnées du client</h2>
      <div class="grid sm:grid-cols-2 gap-3.5 text-[14px]">
        <div class="p-3.5 rounded-[14px] bg-mist border border-line">
          <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block">Nom complet</small>
          <b class="text-[15px] mt-0.5 block">{{ $reservation->nom }}</b>
        </div>
        <div class="p-3.5 rounded-[14px] bg-mist border border-line">
          <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block">Téléphone / WhatsApp</small>
          @if ($waClient)
            <a href="tel:+{{ $waClient }}" class="text-[15px] font-semibold text-sea hover:text-clay mt-0.5 inline-block">{{ $reservation->whatsapp }}</a>
          @else
            <b class="text-[15px] mt-0.5 block">{{ $reservation->whatsapp }}</b>
          @endif
        </div>
        <div class="p-3.5 rounded-[14px] bg-mist border border-line sm:col-span-2">
          <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block">Adresse email</small>
          @if ($reservation->email)
            <a href="mailto:{{ $reservation->email }}" class="text-[15px] font-semibold text-sea hover:text-clay mt-0.5 inline-block break-all">{{ $reservation->email }}</a>
          @else
            <span class="text-faint mt-0.5 block">Non renseignée par le voyageur</span>
          @endif
        </div>
      </div>
    </section>

    <!-- Détails de la sortie demandée -->
    <section class="formcard !p-5">
      <p class="eyebrow">Sortie souhaitée</p>
      <h2 class="font-serif text-[22px] mb-4">Détails de la demande</h2>

      <div class="grid sm:grid-cols-2 gap-3.5 text-[14px]">
        <div class="p-3.5 rounded-[14px] bg-mist border border-line">
          <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block">Excursion</small>
          <b class="text-[15px] mt-0.5 block">{{ $nomExcursion }}</b>
          @if ($reservation->excursion)
            <span class="text-[12px] text-faint">{{ $reservation->excursion->region }} · {{ $reservation->excursion->duree?->label() }}</span>
          @endif
        </div>
        <div class="p-3.5 rounded-[14px] bg-mist border border-line">
          <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block">Date souhaitée</small>
          <b class="text-[15px] mt-0.5 block">{{ $dateFr }}</b>
          <span class="text-[12px] text-faint">{{ $reservation->date_excursion->translatedFormat('l j F Y') }}</span>
        </div>
        <div class="p-3.5 rounded-[14px] bg-mist border border-line">
          <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block">Nombre de voyageurs</small>
          <b class="text-[15px] mt-0.5 block">{{ $reservation->voyageurs }} personne{{ $reservation->voyageurs > 1 ? 's' : '' }}</b>
        </div>
        <div class="p-3.5 rounded-[14px] bg-mist border border-line">
          <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block">Lieu de prise en charge</small>
          <b class="text-[15px] mt-0.5 block">{{ $reservation->lieu_depart ?: 'À préciser avec le client' }}</b>
        </div>
      </div>

      <div class="mt-4 p-4 rounded-[16px] bg-mist2/70 border border-line">
        <small class="text-[11px] uppercase tracking-[.08em] text-faint font-semibold block mb-1.5">Message du voyageur</small>
        @if (filled($reservation->message))
          <p class="text-[14.5px] text-ink leading-relaxed whitespace-pre-line">{{ $reservation->message }}</p>
        @else
          <p class="text-[13.5px] text-faint italic">Aucun message complémentaire laissé par le voyageur.</p>
        @endif
      </div>
    </section>
  </div>

  <!-- Colonne droite : Aperçu excursion + Note interne d'Idrisse -->
  <div class="space-y-5">
    @if ($reservation->photo)
      <div class="bg-white border border-line rounded-[20px] overflow-hidden shadow-[0_4px_16px_rgba(23,38,47,0.035)]">
        <div class="aspect-[16/10] img-frame">
          <img data-img src="{{ \App\Models\Excursion::optimiserUrlPhoto($reservation->photo, 640) }}" alt="{{ $reservation->texteAlternatifPhoto() }}">
        </div>
        @if ($reservation->excursion)
          <div class="p-4 flex items-center justify-between gap-2">
            <div>
              <b class="font-serif text-[19px] block leading-tight">{{ $reservation->excursion->nom }}</b>
              <small class="text-[12px] text-faint">{{ $reservation->excursion->localisation ?: $reservation->excursion->region }}</small>
            </div>
            <a href="{{ route('excursions.show', $reservation->excursion->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost !h-8 !px-3 !text-[12px]">Fiche</a>
          </div>
        @endif
      </div>
    @endif

    <form method="POST" action="{{ route('admin.reservations.note', $reservation) }}" class="formcard !p-5">
      @csrf @method('PATCH')
      <p class="eyebrow">Privé · visible uniquement par Idrisse</p>
      <h2 class="font-serif text-[21px] mb-2">Note interne</h2>
      <div class="field">
        <textarea name="note_admin" class="!h-[110px]" placeholder="Ex. Tarif proposé : 45 000 FCFA, prise en charge confirmée à 8h30…">{{ old('note_admin', $reservation->note_admin) }}</textarea>
      </div>
      <button type="submit" class="btn btn-p btn-s w-full"><svg class="ic"><use href="#i-check"/></svg>Enregistrer la note</button>
    </form>

    <div class="p-4 rounded-[18px] border border-line bg-white flex items-center justify-between gap-3">
      <span class="text-[13px] text-faint">Supprimer cette demande</span>
      <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" onsubmit="return confirm('Supprimer définitivement cette demande ?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-ghost !h-9 !px-3.5 !text-coral !border-coral/35 !text-[12.5px]"><svg class="ic !w-4 !h-4"><use href="#i-trash"/></svg>Supprimer</button>
      </form>
    </div>
  </div>
</div>
@endsection
