@extends('layouts.app')

@section('page', 'reservation')
@section('title', 'Demander une sortie — Idy, guide au Sénégal')
@section('description', 'Choisissez une sortie, une date et le nombre de voyageurs. Idy vous recontacte pour confirmer les détails.')

@section('content')
<main id="main" class="pt-[64px] md:pt-[76px] pb-16">
  <div class="max-w-site mx-auto px-5 md:px-12">

    <nav class="crumb pt-6" aria-label="Fil d’Ariane">
      <a href="{{ route('home') }}">Accueil</a>
      <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      @if ($selection)
        <a href="{{ route('excursions.show', $selection->slug) }}">{{ $selection->nom }}</a>
        <svg class="ic -rotate-90"><use href="#i-chev"/></svg>
      @endif
      <span>Demande de sortie</span>
    </nav>

    @if (session('reservation'))
      @php($reservation = session('reservation'))
      <div class="max-w-[680px] mt-6 bg-white border border-line p-7 md:p-10">
        <div class="grid gap-6 sm:grid-cols-[220px_1fr] items-start">
          @if ($selection?->photo)
            <img src="{{ $selection->photo }}" alt="{{ $selection->texteAlternatifPhoto() }}" width="440" height="320" class="w-full aspect-[4/3] object-cover">
          @endif
          <div>
            <p class="eyebrow">Demande enregistrée</p>
            <h1 class="display text-[30px] md:text-[34px]">Nous revenons vers vous sous 24 h.</h1>
            @if (filled(config('teranga.agence.email')))
              <p class="text-[14px] text-soft leading-relaxed mt-3">Votre demande est enregistrée et une notification est envoyée à Idy par email. Il vérifie la disponibilité puis vous contacte au numéro indiqué.</p>
            @elseif (! empty($reservation['whatsapp_url']))
              <p class="text-[14px] text-soft leading-relaxed mt-3">Votre demande est enregistrée. Transmettez-la à Idy sur WhatsApp avec le bouton ci-dessous pour qu’il puisse vérifier la disponibilité et vous recontacter.</p>
            @else
              <p class="text-[14px] text-soft leading-relaxed mt-3">Votre demande est enregistrée. Le moyen de contact d’Idy doit être configuré pour qu’il puisse la recevoir.</p>
            @endif
            <p class="mt-4 text-[11px] font-semibold uppercase tracking-[.14em] text-faint">Référence</p>
            <span class="ok-ref">{{ $reservation['reference'] }}</span>
            <div class="mt-4 border-t border-line pt-4 text-[13px] flex flex-col gap-2">
              <div class="flex justify-between gap-4"><span class="text-faint">Excursion</span><b class="text-right">{{ $selection?->nom ?? '—' }}</b></div>
              <div class="flex justify-between gap-4"><span class="text-faint">Statut</span><b class="text-right">En attente de confirmation</b></div>
            </div>
          </div>
        </div>
        <div class="flex flex-wrap gap-2.5 mt-7">
          @if (! empty($reservation['whatsapp_url']))
            <a class="btn btn-p" href="{{ $reservation['whatsapp_url'] }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>{{ filled(config('teranga.agence.email')) ? 'Envoyer aussi sur WhatsApp' : 'Envoyer ma demande à Idy' }}</a>
          @endif
          <a class="btn btn-ghost" href="{{ route('excursions.index') }}"><svg class="ic"><use href="#i-compass"/></svg>Voir les excursions</a>
          <a class="btn btn-ghost" href="{{ route('reservations.create') }}">Nouvelle demande</a>
        </div>
      </div>
    @else
      <div class="mt-5 md:mt-6 max-w-[54ch]">
        <h1 class="display text-[clamp(28px,3.8vw,42px)]">Votre prochaine sortie commence ici.</h1>
        <p class="text-[14.5px] leading-relaxed text-soft mt-3">Dites à Idy ce qui vous ferait plaisir. Il vous recontacte pour confirmer la disponibilité et le tarif. Cette demande ne vous engage à aucun paiement.</p>
      </div>

      <div class="grid gap-8 lg:grid-cols-[1fr_340px] lg:gap-10 items-start mt-7">
        <form class="formcard" method="POST" action="{{ route('reservations.store') }}" novalidate>
          @csrf

          @if ($errors->any())
            <div class="alert alert-error" role="alert">
              <p class="font-semibold mb-1.5">Vérifiez les informations suivantes :</p>
              <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $message)
                  <li>{{ $message }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          @if ($catalogue->isEmpty())
            <div class="alert alert-error" role="alert">Aucune excursion n’est disponible pour le moment.</div>
          @else
            <fieldset>
              <legend class="w-full text-[11px] font-semibold uppercase tracking-[.14em] text-faint border-b border-line pb-2 mb-4">Départ</legend>

              <div class="field">
                <label for="excursion_id">Excursion</label>
                <select id="excursion_id" name="excursion_id" required>
                  <option value="" disabled @selected(old('excursion_id', $selection?->id) === null)>Choisissez une sortie</option>
                  @foreach ($catalogue as $item)
                    <option value="{{ $item->id }}"
                      data-nom="{{ $item->nom }}"
                      data-photo="{{ $item->photo }}"
                      data-photo-alt="{{ $item->texteAlternatifPhoto() }}"
                      data-scene="{{ $item->scene_symbol }}"
                      data-duree="{{ $item->duree?->label() }}"
                      data-groupe="{{ $item->groupe_max }}"
                      @selected((int) old('excursion_id', $selection?->id) === $item->id)>
                      {{ $item->nom }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                <div class="field">
                  <label for="date_excursion">Date de départ</label>
                  <input id="date_excursion" name="date_excursion" type="date" required
                    min="{{ now()->addDays($delai)->toDateString() }}"
                    max="{{ now()->addDays($horizon)->toDateString() }}"
                    value="{{ old('date_excursion', now()->addDays($delai)->toDateString()) }}">
                </div>
                <div class="field">
                  <label for="voyageurs">Nombre de voyageurs</label>
                  <select id="voyageurs" name="voyageurs" required>
                    @for ($i = 1; $i <= $voyageursMax; $i++)
                      <option value="{{ $i }}" @selected((int) old('voyageurs', 2) === $i)>{{ $i }} voyageur{{ $i > 1 ? 's' : '' }}</option>
                    @endfor
                  </select>
                </div>
              </div>

              <div class="field">
                <label for="lieu_depart">Lieu de prise en charge souhaité <span class="text-faint font-normal">(facultatif)</span></label>
                <input id="lieu_depart" name="lieu_depart" type="text" maxlength="200" autocomplete="street-address"
                  value="{{ old('lieu_depart') }}" placeholder="Ex. votre hôtel, un quartier ou un lieu de rendez-vous">
                <small class="text-faint block mt-1.5">Vous pourrez le préciser plus tard si vous ne le connaissez pas encore.</small>
              </div>
            </fieldset>

            <fieldset class="mt-8">
              <legend class="w-full text-[11px] font-semibold uppercase tracking-[.14em] text-faint border-b border-line pb-2 mb-4">Coordonnées</legend>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                <div class="field">
                  <label for="nom">Nom complet</label>
                  <input id="nom" name="nom" type="text" placeholder="Awa Diop" autocomplete="name" value="{{ old('nom') }}" required>
                </div>
                <div class="field">
                  <label for="whatsapp">WhatsApp</label>
                  <input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" placeholder="+221 77 123 45 67" autocomplete="tel" value="{{ old('whatsapp') }}" required>
                </div>
              </div>

              <div class="field">
                <label for="email">Email <span class="text-faint font-normal">(facultatif)</span></label>
                <input id="email" name="email" type="email" placeholder="vous@exemple.com" autocomplete="email" value="{{ old('email') }}">
              </div>
            </fieldset>

            <fieldset class="mt-8">
              <legend class="w-full text-[11px] font-semibold uppercase tracking-[.14em] text-faint border-b border-line pb-2 mb-4">Précisions</legend>
              <div class="field">
                <label for="message">Message <span class="text-faint font-normal">(facultatif)</span></label>
                <textarea id="message" name="message" placeholder="Horaire souhaité, enfant à bord, demande particulière…">{{ old('message') }}</textarea>
              </div>
            </fieldset>

            <div class="formnote mb-5"><svg class="ic"><use href="#i-info"/></svg>Aucun paiement à cette étape. Idy vous confirme le tarif avant toute réservation définitive.</div>
            <button class="btn btn-p w-full" type="submit"><svg class="ic"><use href="#i-send"/></svg>Envoyer ma demande à Idy</button>
            <p class="formnote"><svg class="ic"><use href="#i-shield"/></svg>Idy vous répond sous 24 h ouvrées pour confirmer votre demande.</p>
          @endif
        </form>

        <aside class="reserve-aside">
          <div class="bg-white border border-line p-5">
            <div class="recap-media">
              @if ($selection?->photo)
                <img id="recapImage" src="{{ $selection->photo }}" alt="{{ $selection->texteAlternatifPhoto() }}" width="680" height="425" loading="lazy">
              @else
                <div id="recapPlaceholder" class="recap-placeholder">Choisissez une sortie pour voir son aperçu.</div>
                <img id="recapImage" class="hidden" alt="" width="680" height="425" loading="lazy">
              @endif
            </div>
            <b id="recapNom" class="font-serif text-[19px] leading-tight block">{{ $selection?->nom ?? 'Choisissez une sortie' }}</b>
            <p id="recapMeta" class="text-[12.5px] text-faint mt-1.5">{{ $selection ? $selection->duree?->label().' · Groupe '.$selection->groupe_max : 'Les détails de la sortie apparaîtront ici.' }}</p>

            <div class="mt-4 pt-4 border-t border-line flex flex-col gap-2 text-[12.5px]">
              <div class="flex justify-between gap-3"><span class="text-faint">Date</span><b id="recapDate" class="text-right">—</b></div>
              <div class="flex justify-between gap-3"><span class="text-faint">Voyageurs</span><b id="recapVoyageurs" class="text-right">—</b></div>
              <div class="flex justify-between gap-3"><span class="text-faint">Départ souhaité</span><b id="recapLieu" class="text-right">À préciser</b></div>
            </div>

            <p class="text-[11.5px] leading-relaxed text-faint mt-4 pt-4 border-t border-line">Votre demande est sans paiement. Idy vous contacte pour confirmer le tarif et les modalités.</p>
          </div>
        </aside>
      </div>
    @endif
  </div>
</main>
@endsection

@if (! session('reservation'))
  @push('scripts')
    <script>
    (function(){
      var select=document.getElementById('excursion_id');
      if(!select)return;
      var voyageurs=document.getElementById('voyageurs');
      var date=document.getElementById('date_excursion');
      var lieuDepart=document.getElementById('lieu_depart');
      function fmtDate(v){try{return new Date(v+'T12:00:00').toLocaleDateString('fr-FR',{day:'2-digit',month:'long',year:'numeric'})}catch(e){return v||'—'}}
      function maj(){
        var option=select.options[select.selectedIndex];
        if(!option)return;
        var nom=option.getAttribute('data-nom')||'';
        var photo=option.getAttribute('data-photo');
        var photoAlt=option.getAttribute('data-photo-alt')||nom;
        var duree=option.getAttribute('data-duree')||'';
        var groupe=option.getAttribute('data-groupe')||'';
        var guests=parseInt(voyageurs.value,10)||1;

        document.getElementById('recapNom').textContent=nom;
        document.getElementById('recapMeta').textContent=(duree?duree+' · ':'')+(groupe?'Groupe '+groupe:'');
        document.getElementById('recapDate').textContent=fmtDate(date?date.value:'');
        document.getElementById('recapVoyageurs').textContent=guests+' voyageur'+(guests>1?'s':'');
        document.getElementById('recapLieu').textContent=lieuDepart&&lieuDepart.value.trim()?lieuDepart.value.trim():'À préciser';

        var image=document.getElementById('recapImage');
        if(image&&photo){
          image.src=photo;image.alt=photoAlt;image.classList.remove('hidden');
          var placeholder=document.getElementById('recapPlaceholder');
          if(placeholder)placeholder.classList.add('hidden');
        }
      }
      select.addEventListener('change',maj);
      if(voyageurs)voyageurs.addEventListener('change',maj);
      if(date)date.addEventListener('change',maj);
      if(lieuDepart)lieuDepart.addEventListener('input',maj);
      maj();
    })();
    </script>
  @endpush
@endif
