@extends('layouts.app')

@section('page', 'reservation')
@section('title', __('Demander une sortie — Baobab Free Life Travel'))
@section('description', __('Choisissez une sortie, une date et le nombre de voyageurs. Idrisse (Baobab Free Life Travel) vous recontacte pour confirmer les détails.'))

@php
    $dateMinCarbon = now()->addDays($delai)->startOfDay();
    $dateMin = $dateMinCarbon->toDateString();
    $dateMax = now()->addDays($horizon)->toDateString();
    $prochainMercredi = $dateMinCarbon->copy();
    while (! $prochainMercredi->isWednesday()) {
        $prochainMercredi->addDay();
    }
    $estMercrediUniquement = $selection?->slug === 'marche-de-ngueniene';
    $dateDefault = old('date_excursion', $estMercrediUniquement ? $prochainMercredi->toDateString() : $dateMin);
    $voyageursDefault = (int) old('voyageurs', 2);
    $quickDates = [
        ['label' => __('Demain'), 'date' => now()->addDays(max(1, $delai))->toDateString()],
        ['label' => __('Dans 3 jours'), 'date' => now()->addDays(max(3, $delai))->toDateString()],
        ['label' => __('Semaine prochaine'), 'date' => now()->addDays(max(7, $delai))->toDateString()],
    ];
    $selectionNom = $selection ? __($selection->nom) : null;
@endphp

@section('content')
<main id="main" class="pt-[76px] md:pt-[104px] pb-16 md:pb-24">
  <div class="max-w-site mx-auto px-4 md:px-10 lg:px-12">

    <nav class="crumb mb-4" aria-label="{{ __('Fil d’Ariane') }}">
      <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
      <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      @if ($selection)
        <a href="{{ route('excursions.show', $selection->slug) }}">{{ $selectionNom }}</a>
        <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      @endif
      <span>{{ __('Demande de sortie') }}</span>
    </nav>

    @if (session('reservation'))
      @php
        $reservation = session('reservation');
      @endphp
      <div class="max-w-[700px] mt-4 bg-white border border-line rounded-[24px] p-6 md:p-10 shadow-[0_12px_36px_rgba(23,38,47,0.06)]">
        <div class="ok-badge"><svg class="ic !w-6 !h-6"><use href="#i-check"/></svg></div>
        <p class="eyebrow">{{ __('Demande enregistrée') }}</p>
        <h1 class="display text-[28px] md:text-[36px]">{{ __('Merci ! Idrisse revient vers vous sous 24 h.') }}</h1>

        @if (filled($agence['email'] ?? config('teranga.agence.email')))
          <p class="text-[14.5px] text-soft leading-relaxed mt-3">{{ __('Votre demande est bien enregistrée et transmise à Idrisse (Baobab Free Life Travel) par email. Il vérifie la disponibilité et vous recontacte rapidement au numéro indiqué.') }}</p>
        @elseif (! empty($reservation['whatsapp_url']))
          <p class="text-[14.5px] text-soft leading-relaxed mt-3">{{ __('Votre demande est enregistrée. Envoyez-la directement à Idrisse sur WhatsApp avec le bouton ci-dessous pour recevoir une réponse rapide.') }}</p>
        @else
          <p class="text-[14.5px] text-soft leading-relaxed mt-3">{{ __('Votre demande a bien été enregistrée. Conservez votre référence ci-dessous ; Idrisse reviendra vers vous très prochainement.') }}</p>
        @endif

        <div class="mt-5">
          <p class="text-[11px] font-bold uppercase tracking-[.14em] text-faint">{{ __('Référence de votre demande (toucher pour copier)') }}</p>
          <button type="button" class="ok-ref-btn" data-copy="{{ $reservation['reference'] }}">
            <span>{{ $reservation['reference'] }}</span>
            <svg class="ic"><use href="#i-copy"/></svg>
          </button>
        </div>

        <div class="mt-2 bg-mist rounded-[18px] p-4 border border-line flex flex-col gap-2.5 text-[13.5px]">
          <div class="flex justify-between gap-4"><span class="text-faint">{{ __('Excursion') }}</span><b class="text-right">{{ filled($reservation['excursion_nom'] ?? null) ? __($reservation['excursion_nom']) : ($selectionNom ?? '—') }}</b></div>
          @if (! empty($reservation['date_excursion']))
            <div class="flex justify-between gap-4"><span class="text-faint">{{ __('Date souhaitée') }}</span><b class="text-right">{{ $reservation['date_excursion'] }}</b></div>
          @endif
          @if (! empty($reservation['voyageurs']))
            <div class="flex justify-between gap-4"><span class="text-faint">{{ __('Voyageurs') }}</span><b class="text-right">{{ $reservation['voyageurs'] }} {{ $reservation['voyageurs'] > 1 ? __('voyageurs') : __('voyageur') }}</b></div>
          @endif
          @if (! empty($reservation['lieu_depart']))
            <div class="flex justify-between gap-4"><span class="text-faint">{{ __('Départ souhaité') }}</span><b class="text-right">{{ $reservation['lieu_depart'] }}</b></div>
          @endif
          <div class="flex justify-between gap-4"><span class="text-faint">{{ __('Statut') }}</span><b class="text-right text-ok">{{ __('En attente de confirmation') }}</b></div>
        </div>

        <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 mt-7">
          @if (! empty($reservation['whatsapp_url']))
            <a class="btn btn-wa" href="{{ $reservation['whatsapp_url'] }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>{{ filled($agence['email'] ?? config('teranga.agence.email')) ? __('Envoyer aussi sur WhatsApp') : __('Envoyer à Idrisse sur WhatsApp') }}</a>
          @endif
          <a class="btn btn-ghost" href="{{ route('excursions.index') }}"><svg class="ic"><use href="#i-compass"/></svg>{{ __('Voir les excursions') }}</a>
          <a class="btn btn-ghost" href="{{ route('reservations.create') }}">{{ __('Nouvelle demande') }}</a>
        </div>
      </div>
    @else
      <div class="max-w-[54ch]">
        <p class="eyebrow">{{ __('Sans engagement · Sans paiement') }}</p>
        <h1 class="display text-[clamp(28px,5vw,44px)]">{{ __('Préparons votre sortie.') }}</h1>
        <p class="text-[14.5px] leading-relaxed text-soft mt-2.5">{{ __('Choisissez votre excursion et vos dates. Idrisse vous confirme la disponibilité et le tarif avant toute réservation définitive.') }}</p>
      </div>

      <!-- Aperçu compact en direct en haut sur mobile -->
      <div class="lg:hidden mt-5 bg-white border border-line rounded-[20px] p-3.5 flex items-center gap-3.5 shadow-[0_6px_20px_rgba(23,38,47,0.04)]">
        <div class="w-[78px] h-[64px] rounded-[12px] overflow-hidden shrink-0 img-frame {{ $selection?->photo ? '' : 'img-ready' }}">
          <div id="recapMobilePlaceholder" class="w-full h-full grid place-items-center bg-mist2 text-clay {{ $selection?->photo ? 'hidden' : '' }}"><svg class="ic"><use href="#i-compass"/></svg></div>
          <img id="recapMobileImage" @if ($selection?->photo) src="{{ $selection->photoPourLargeur(320) }}" @endif alt="{{ $selection ? __($selection->texteAlternatifPhoto()) : '' }}" width="156" height="128" class="{{ $selection?->photo ? '' : 'hidden' }}">
        </div>
        <div class="min-w-0 flex-1">
          <b id="recapMobileNom" class="font-serif text-[17px] leading-tight block truncate">{{ $selectionNom ?? __('Choisissez une sortie') }}</b>
          <p id="recapMobileMeta" class="text-[12px] text-faint mt-0.5 truncate">{{ $selection ? $selection->duree?->label().' · '.__('Groupe').' '.$selection->groupe_max : __('Sélectionnez ci-dessous') }}</p>
        </div>
      </div>

      <div class="grid gap-7 lg:grid-cols-[1fr_350px] lg:gap-10 items-start mt-5 lg:mt-7">
        <form id="reservationForm" class="formcard" method="POST" action="{{ route('reservations.store') }}" novalidate>
          @csrf

          @if ($errors->any())
            <div class="alert alert-error" role="alert">
              <p class="font-semibold mb-1.5">{{ __('Vérifiez les informations suivantes :') }}</p>
              <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $message)
                  <li>{{ $message }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          @if ($catalogue->isEmpty())
            <div class="alert alert-error" role="alert">{{ __('Aucune excursion n’est disponible pour le moment.') }}</div>
          @else
            <fieldset>
              <legend class="w-full text-[11px] font-bold uppercase tracking-[.14em] text-clay border-b border-line pb-2 mb-4">1 · {{ __('Votre sortie') }}</legend>

              <div class="field">
                <label for="excursion_id">{{ __('Excursion souhaitée') }}</label>
                <select id="excursion_id" name="excursion_id" required>
                  <option value="" disabled @selected(old('excursion_id', $selection?->id) === null)>{{ __('Choisissez une sortie') }}</option>
                  @foreach ($catalogue as $item)
                    <option value="{{ $item->id }}"
                      data-slug="{{ $item->slug }}"
                      data-jour-unique="{{ $item->slug === 'marche-de-ngueniene' ? '3' : '' }}"
                      data-nom="{{ __($item->nom) }}"
                      data-photo="{{ $item->photoPourLargeur(640) }}"
                      data-photo-alt="{{ __($item->texteAlternatifPhoto()) }}"
                      data-duree="{{ $item->duree?->label() }}"
                      data-groupe="{{ $item->groupe_max }}"
                      @selected((int) old('excursion_id', $selection?->id) === $item->id)>
                      {{ __($item->nom) }} — {{ $item->region }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                <div class="field">
                  <label for="date_excursion">{{ __('Date souhaitée') }}</label>
                  <input id="date_excursion" name="date_excursion" type="date" required
                    min="{{ $dateMin }}"
                    max="{{ $dateMax }}"
                    value="{{ $dateDefault }}">
                  <p id="dateMercrediHint" class="{{ $estMercrediUniquement ? '' : 'hidden' }} text-[12px] font-semibold text-clay mt-1.5">
                    {{ __('Le marché de Ngueniène n’a lieu que le mercredi.') }}
                  </p>
                  <div class="flex flex-wrap gap-1.5 mt-2" id="quickDatesRow" aria-label="{{ __('Dates rapides') }}">
                    @foreach ($quickDates as $qd)
                      <button type="button" class="quick-chip {{ $dateDefault === $qd['date'] ? 'active' : '' }}" data-quick-date="{{ $qd['date'] }}" data-default-label="{{ $qd['label'] }}" data-default-date="{{ $qd['date'] }}">{{ $qd['label'] }}</button>
                    @endforeach
                  </div>
                </div>

                <div class="field">
                  <label for="voyageurs">{{ __('Nombre de voyageurs') }}</label>
                  <div class="stepper" data-stepper data-min="1" data-max="{{ $voyageursMax }}">
                    <button type="button" class="stepper-btn" data-step="-1" aria-label="{{ __('Retirer un voyageur') }}"><svg class="ic"><use href="#i-minus"/></svg></button>
                    <span class="stepper-val" id="voyageursLabel">{{ $voyageursDefault }} {{ $voyageursDefault > 1 ? __('voyageurs') : __('voyageur') }}</span>
                    <button type="button" class="stepper-btn" data-step="1" aria-label="{{ __('Ajouter un voyageur') }}"><svg class="ic"><use href="#i-plus"/></svg></button>
                  </div>
                  <input id="voyageurs" name="voyageurs" type="hidden" value="{{ $voyageursDefault }}">
                  <noscript>
                    <input name="voyageurs" type="number" min="1" max="{{ $voyageursMax }}" value="{{ $voyageursDefault }}" class="mt-2">
                  </noscript>
                </div>
              </div>

              <div class="field">
                <label for="lieu_depart">{{ __('Lieu de prise en charge') }} <span class="text-faint font-normal">({{ __('facultatif') }})</span></label>
                <input id="lieu_depart" name="lieu_depart" type="text" maxlength="200" autocomplete="street-address"
                  value="{{ old('lieu_depart') }}" placeholder="{{ __('Ex. votre hôtel, Saly, Dakar Plateau…') }}">
              </div>
            </fieldset>

            <fieldset class="mt-6">
              <legend class="w-full text-[11px] font-bold uppercase tracking-[.14em] text-clay border-b border-line pb-2 mb-4">2 · {{ __('Vos coordonnées') }}</legend>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                <div class="field">
                  <label for="nom">{{ __('Nom complet') }}</label>
                  <input id="nom" name="nom" type="text" placeholder="Awa Diop" autocomplete="name" value="{{ old('nom') }}" required>
                </div>
                <div class="field">
                  <label for="whatsapp">{{ __('Téléphone / WhatsApp') }}</label>
                  <input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" placeholder="+221 77 123 45 67" autocomplete="tel" value="{{ old('whatsapp') }}" required>
                </div>
              </div>

              <div class="field">
                <label for="email">{{ __('Email') }} <span class="text-faint font-normal">({{ __('facultatif') }})</span></label>
                <input id="email" name="email" type="email" placeholder="{{ __('vous@exemple.com') }}" autocomplete="email" value="{{ old('email') }}">
              </div>
            </fieldset>

            <fieldset class="mt-6">
              <legend class="w-full text-[11px] font-bold uppercase tracking-[.14em] text-clay border-b border-line pb-2 mb-4">3 · {{ __('Précisions') }}</legend>
              <div class="field">
                <label for="message">{{ __('Un message pour Idrisse') }} <span class="text-faint font-normal">({{ __('facultatif') }})</span></label>
                <textarea id="message" name="message" placeholder="{{ __('Format privé, enfants à bord, horaire souhaité…') }}">{{ old('message') }}</textarea>
              </div>
            </fieldset>

            <button class="btn btn-clay w-full mt-2" type="submit"><svg class="ic"><use href="#i-send"/></svg>{{ __('Envoyer ma demande à Idrisse') }}</button>
            <p class="formnote"><svg class="ic"><use href="#i-shield"/></svg>{{ __('Aucun paiement à cette étape. Réponse personnelle d’Idrisse sous 24 h ouvrées.') }}</p>
          @endif
        </form>

        <!-- Récapitulatif collant desktop -->
        <aside class="reserve-aside hidden lg:block">
          <div class="bg-white border border-line rounded-[22px] p-5 shadow-[0_8px_28px_rgba(23,38,47,0.05)]">
            <div class="recap-media img-frame {{ $selection?->photo ? '' : 'img-ready' }}">
              <div id="recapPlaceholder" class="recap-placeholder {{ $selection?->photo ? 'hidden' : '' }}">{{ __('Choisissez une sortie pour voir son aperçu.') }}</div>
              <img id="recapImage" data-img @if ($selection?->photo) src="{{ $selection->photoPourLargeur(640) }}" @endif alt="{{ $selection ? __($selection->texteAlternatifPhoto()) : '' }}" width="640" height="400" loading="lazy" class="{{ $selection?->photo ? '' : 'hidden' }}">
            </div>
            <b id="recapNom" class="font-serif text-[21px] leading-tight block">{{ $selectionNom ?? __('Choisissez une sortie') }}</b>
            <p id="recapMeta" class="text-[12.5px] text-faint mt-1">{{ $selection ? $selection->duree?->label().' · '.__('Groupe').' '.$selection->groupe_max : __('Les détails de la sortie apparaîtront ici.') }}</p>

            <div class="mt-4 pt-4 border-t border-line flex flex-col gap-2.5 text-[13px]">
              <div class="flex justify-between gap-3"><span class="text-faint">{{ __('Date') }}</span><b id="recapDate" class="text-right">—</b></div>
              <div class="flex justify-between gap-3"><span class="text-faint">{{ __('Voyageurs') }}</span><b id="recapVoyageurs" class="text-right">—</b></div>
              <div class="flex justify-between gap-3"><span class="text-faint">{{ __('Départ souhaité') }}</span><b id="recapLieu" class="text-right">{{ __('À préciser') }}</b></div>
            </div>

            <p class="text-[12px] leading-relaxed text-faint mt-4 pt-4 border-t border-line">{{ __('Demande sans paiement. Idrisse vous confirme la disponibilité, le tarif et le rendez-vous.') }}</p>
          </div>
        </aside>
      </div>
    @endif
  </div>
</main>
@endsection
