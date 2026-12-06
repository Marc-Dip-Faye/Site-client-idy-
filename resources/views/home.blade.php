@extends('layouts.app')

@php
    $regions = $options['regions'];
    $whatsapp = preg_replace('/\D/', '', (string) ($agence['whatsapp'] ?? ''));
    $emailAgence = $agence['email'] ?? null;
    $hero = $regions[0] ?? [
        'valeur' => 'Sénégal',
        'total' => $options['total'],
        'accroche' => 'Cinq régions couvertes',
        'photo' => config('teranga.photos.regions.Dakar'),
        'photo_alt' => 'Littoral sénégalais',
    ];
@endphp

@section('page', 'home')
@section('title', 'Idy — Guide local au Sénégal | Excursions à votre rythme')
@section('description', 'Bonjour, moi c’est Idy. Je vous accompagne à la découverte de Gorée, du Lac Rose, du Saloum et des plus beaux coins du Sénégal.')

@section('content')
<main id="main">

  <!-- ================= OUVERTURE ================= -->
  <section id="accueil" data-nav="accueil" class="pt-16 md:pt-[76px]">
    <div class="max-w-site mx-auto px-5 md:px-12 pt-10 md:pt-14">
      <div class="grid gap-7 lg:grid-cols-[1fr_auto] lg:items-end">
        <div class="stage" style="--sd:.05s">
          <p class="eyebrow"><span class="idy-live-dot"></span>Guide local · Dakar, Sénégal</p>
          <h1 class="display mt-3 text-[clamp(42px,7vw,76px)] max-w-[14ch]">Bonjour, moi c’est <span class="idy-script">Idy.</span></h1>
          <p class="text-[16px] md:text-[18px] leading-relaxed text-soft mt-5 max-w-[55ch]">Je vous emmène découvrir le Sénégal comme je l’aime : ses histoires, ses paysages et les belles rencontres en chemin.</p>
          <div class="flex flex-wrap items-center gap-3 mt-7">
            <a class="btn btn-p" href="{{ route('excursions.index') }}">Trouver mon excursion <svg class="ic"><use href="#i-arrow"/></svg></a>
            <a class="idy-text-link" href="{{ route('contact') }}"><svg class="ic"><use href="#i-wa"/></svg>Parler directement à Idy</a>
          </div>
        </div>
        <div class="idy-personal-note reveal" style="--d:120ms">
          <span class="idy-note-mark">I</span>
          <span><b>Votre guide, Idy</b><small>Un seul interlocuteur, du premier message au retour.</small></span>
        </div>
      </div>

      <div class="grid gap-5 lg:grid-cols-[1fr_318px] mt-8 md:mt-12 items-stretch">
        <figure class="hero-figure idy-hero-figure stage" style="--sd:.15s" id="heroPhoto">
          <img id="heroImage" src="{{ $hero['photo'] }}" alt="{{ $hero['photo_alt'] }}" width="1600" height="1000" fetchpriority="high" decoding="async">
          <figcaption class="hero-caption">
            <div>
              <h2 id="heroRegion">{{ $hero['valeur'] }}</h2>
              <p id="heroAccroche">{{ $hero['accroche'] }} · {{ $hero['total'] }} excursion{{ $hero['total'] > 1 ? 's' : '' }}</p>
            </div>
            <a class="btn btn-white btn-s" id="heroLink" href="{{ route('excursions.index', ['region' => $hero['valeur']]) }}" data-region="{{ $hero['valeur'] }}">Voir les idées de sortie</a>
          </figcaption>
        </figure>

        <div class="lg:pl-2" id="destinations">
          <p class="eyebrow">Destinations</p>
          <ul class="dest-list" id="destList">
            @foreach ($regions as $indexRegion => $region)
              <li>
                <button type="button"
                  class="dest-item {{ $indexRegion === 0 ? 'active' : '' }}"
                  data-dest
                  data-dest-name="{{ $region['valeur'] }}"
                  data-dest-photo="{{ $region['photo'] }}"
                  data-dest-alt="{{ $region['photo_alt'] }}"
                  data-dest-accroche="{{ $region['accroche'] }}"
                  data-dest-total="{{ $region['total'] }}"
                  aria-pressed="{{ $indexRegion === 0 ? 'true' : 'false' }}">
                  <img src="{{ $region['photo'] }}" alt="" width="92" height="80" loading="lazy" decoding="async">
                  <span>
                    <b>{{ $region['valeur'] }}</b>
                    <small>{{ $region['accroche'] }}</small>
                  </span>
                  <span class="flex items-center gap-2 text-[11.5px] num text-faint">{{ $region['total'] }}<svg class="ic"><use href="#i-arrow"/></svg></span>
                </button>
              </li>
            @endforeach
          </ul>
          <p class="text-[12px] leading-relaxed text-faint mt-4">Un endroit vous attire ? Choisissez-le pour voir les sorties proposées par Idy.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CATALOGUE ================= -->
  <section id="explorer" data-nav="explorer" class="pt-14 md:pt-20 pb-4">
    <div class="max-w-site mx-auto px-5 md:px-12">
      <div class="sec-head reveal">
        <div>
          <h2 class="sec-title">Où est-ce qu’on part ?</h2>
          <p class="sec-sub">Des idées de sorties pour découvrir le Sénégal à votre rythme. Choisissez une destination ou laissez-vous guider.</p>
        </div>
        <a class="linkmore" href="{{ route('excursions.index') }}">Toutes les excursions <svg class="ic"><use href="#i-arrow"/></svg></a>
      </div>

      <form class="reveal" id="filtresForm" method="GET" action="{{ route('home') }}" role="search">
        <div class="grid gap-2.5 md:grid-cols-[minmax(0,1fr)_auto_auto] items-center">
          <label class="searchbox" aria-label="Rechercher une excursion">
            <svg class="ic"><use href="#i-search"/></svg>
            <input type="search" id="searchInput" name="q" value="{{ $filtres->q }}" placeholder="Rechercher une excursion, une région…" autocomplete="off">
          </label>
          <div class="sortbox md:w-[200px]">
            <select id="dureeSelect" name="duree" aria-label="Filtrer par durée">
              <option value="">Toutes les durées</option>
              @foreach ($options['durees'] as $duree)
                <option value="{{ $duree['valeur'] }}" @selected($filtres->duree?->value === $duree['valeur'])>{{ $duree['libelle'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="sortbox md:w-[210px]">
            <select id="sortSelect" name="tri" aria-label="Trier les excursions">
              @foreach ($options['tris'] as $valeurTri => $libelleTri)
                <option value="{{ $valeurTri }}" @selected($filtres->tri->value === $valeurTri)>{{ $libelleTri }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="chiprow flex flex-nowrap overflow-x-auto items-center gap-2 mt-3 -mr-5 pr-5 pb-1 md:flex-wrap md:overflow-visible md:mr-0 md:pr-0" id="chipRow">
          <a class="chip {{ $filtres->aDesFiltres() ? '' : 'active' }}" href="{{ route('home') }}#explorer" data-categorie="">Toutes</a>
          @foreach ($options['categories'] as $categorie)
            <a class="chip {{ $filtres->categorie?->value === $categorie['valeur'] ? 'active' : '' }}" href="{{ route('home', ['categorie' => $categorie['valeur']]) }}#explorer" data-categorie="{{ $categorie['valeur'] }}">{{ $categorie['nom_court'] }}</a>
          @endforeach
          <span class="w-px h-5 bg-line2 shrink-0 mx-1 hidden md:block" aria-hidden="true"></span>
          <button class="chip chip-fav {{ $filtres->favoris !== null ? 'active' : '' }}" data-favoris="1" type="button"><svg class="ic"><use href="#i-heart"/></svg>Mes favoris <span id="favCount">0</span></button>
        </div>

        <input type="hidden" id="filtreCategorie" name="categorie" value="{{ $filtres->categorie?->value }}">
        <input type="hidden" id="filtreRegion" name="region" value="{{ $filtres->region }}">
        <input type="hidden" id="filtreFavoris" value="{{ $filtres->favoris !== null ? '1' : '0' }}">
      </form>

      <p id="annonceResultats" class="sr-only" role="status" aria-live="polite"></p>
      @include('partials.excursions.results')
    </div>
  </section>

  <!-- ================= ORGANISATION ================= -->
  <section id="pourquoi" data-nav="explorer" class="pt-12 md:pt-16">
    <div class="max-w-site mx-auto px-5 md:px-12">
      <div class="grid gap-8 lg:grid-cols-[300px_1fr] lg:gap-12">
        <div class="reveal">
          <h2 class="sec-title">Une sortie simple, du début à la fin</h2>
          <p class="sec-sub">Vous choisissez une idée, on échange, puis Idy s’occupe de vous guider sur place.</p>
          <div class="reveal flex items-center gap-2 flex-wrap mt-6 text-[11px] text-faint">
            <span class="mr-1">Paiements acceptés</span>
            <span class="paypill">Wave</span><span class="paypill">Orange Money</span><span class="paypill">Free Money</span><span class="paypill">Visa</span><span class="paypill">Mastercard</span>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-7">
          <div class="whycard reveal" style="--d:0ms">
            <span class="why-tile"><svg class="ic"><use href="#i-compass"/></svg></span>
          <h3>Un guide à vos côtés</h3>
          <p>Vous échangez directement avec Idy, qui vous accompagne et partage les histoires des lieux visités.</p>
          </div>
          <div class="whycard reveal" style="--d:60ms">
            <span class="why-tile"><svg class="ic"><use href="#i-users"/></svg></span>
          <h3>À votre rythme</h3>
          <p>Les sorties se font en petit groupe. Pour un format privé ou une demande particulière, parlons-en.</p>
          </div>
          <div class="whycard reveal" style="--d:120ms">
            <span class="why-tile"><svg class="ic"><use href="#i-shield"/></svg></span>
          <h3>Les détails sont clairs</h3>
          <p>Durée, programme et prestations comprises sont précisés sur chaque sortie avant votre demande.</p>
          </div>
          <div class="whycard reveal" style="--d:180ms">
            <span class="why-tile"><svg class="ic"><use href="#i-card"/></svg></span>
          <h3>On confirme ensemble</h3>
          <p>Après votre demande, Idy vérifie la disponibilité et vous confirme le rendez-vous avant tout paiement.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= AVIS ================= -->
  <section id="avis" data-nav="avis" class="pt-14 md:pt-20">
    <div class="max-w-site mx-auto px-5 md:px-12">
      <div class="sec-head reveal">
        <div>
          <h2 class="sec-title">Avis des voyageurs</h2>
          <p class="sec-sub">Quelques mots de voyageurs après leur découverte du Sénégal avec un guide local.</p>
        </div>
      </div>
      <div class="grid gap-8 lg:grid-cols-[320px_1fr] lg:gap-10 items-start">
        <div class="rate-card reveal">
          <div class="rate-big">{{ number_format($statistiques['note_moyenne'], 1, ',', ' ') }}</div>
          <div class="stars" aria-label="{{ number_format($statistiques['note_moyenne'], 1, ',', ' ') }} étoiles sur 5"><svg class="ic st"><use href="#i-star"/></svg><svg class="ic st"><use href="#i-star"/></svg><svg class="ic st"><use href="#i-star"/></svg><svg class="ic st"><use href="#i-star"/></svg><svg class="ic st"><use href="#i-star"/></svg></div>
          <p>{{ number_format($statistiques['avis'], 0, ',', ' ') }} avis cumulés</p>
          @foreach ($statistiques['categories'] as $categorieNote)
            <div class="bar"><span>{{ $categorieNote['nom_court'] }}</span><span class="track"><i style="--w:{{ $categorieNote['largeur'] }}%"></i></span><span class="num">{{ number_format($categorieNote['note'], 1, ',', ' ') }}</span></div>
          @endforeach
          <button class="btn btn-ghost btn-s w-full mt-5" id="reviewOpenBtn"><svg class="ic"><use href="#i-star"/></svg>Laisser un avis</button>
        </div>
        <div class="reveal" id="revTrack"></div>
      </div>
    </div>
  </section>

  <!-- ================= APPEL ================= -->
  <section id="cta" data-nav="avis" class="pt-14 md:pt-20">
    <div class="max-w-site mx-auto px-5 md:px-12">
      <div class="cta-band reveal flex flex-col md:flex-row md:items-end md:justify-between gap-6">
        <div>
          <h2>On prépare votre sortie ?</h2>
          <p>Dites à Idy quand vous souhaitez partir et ce qui vous ferait plaisir. Il vous répond personnellement sous 24 h ouvrées.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-start gap-3 shrink-0">
          <a class="btn btn-white" id="ctaBookBtn" href="{{ route('reservations.create') }}"><svg class="ic"><use href="#i-send"/></svg>Faire une demande</a>
          @if ($whatsapp)
            <a class="btn" style="border:1px solid rgba(251,249,245,.3);color:#FBF9F5" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>Parler avec Idy</a>
          @else
            <a class="btn" style="border:1px solid rgba(251,249,245,.3);color:#FBF9F5" href="{{ route('contact') }}">Poser une question</a>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CONTACT ================= -->
  <section id="contact" data-nav="contact" class="pt-14 md:pt-20 pb-14 md:pb-20">
    <div class="max-w-site mx-auto px-5 md:px-12">
      <div class="grid gap-10 lg:grid-cols-[1fr_1.1fr] lg:gap-14 items-start">
        <div class="reveal">
          <h2 class="sec-title">Un mot à Idy ?</h2>
          <p class="sec-sub">Une question, une envie de sortie ou une demande sur mesure ? Écrivez directement à votre guide.</p>
          <div class="flex flex-col gap-5 mt-7">
            @if ($whatsapp)
              <a class="citem" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><span class="tile"><svg class="ic"><use href="#i-wa"/></svg></span><span><small>WhatsApp</small><b>Écrire à Idy</b></span></a>
            @endif
            @if (filled($emailAgence))
              <a class="citem" href="mailto:{{ $emailAgence }}"><span class="tile"><svg class="ic"><use href="#i-mail"/></svg></span><span><small>Email</small><b>{{ $emailAgence }}</b></span></a>
            @endif
            <div class="citem"><span class="tile"><svg class="ic"><use href="#i-pin"/></svg></span><span><small>Rendez-vous</small><b>Le point de départ est confirmé avec Idy.</b></span></div>
            <div class="citem"><span class="tile"><svg class="ic"><use href="#i-clock"/></svg></span><span><small>Horaires</small><b>Lundi – samedi, 8h30 à 19h00 (GMT)</b></span></div>
          </div>
        </div>

        <form class="formcard reveal" id="contactForm" style="--d:100ms" novalidate>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
            <div class="field" id="fName"><label for="cName">Nom complet</label><input id="cName" type="text" placeholder="Awa Diop" autocomplete="name"><small class="err">Indiquez votre nom.</small></div>
            <div class="field" id="fEmail"><label for="cEmail">Email</label><input id="cEmail" type="email" placeholder="vous@exemple.com" autocomplete="email"><small class="err">Adresse email invalide.</small></div>
          </div>
          <div class="field"><label for="cSubject">Sujet</label>
            <select id="cSubject"><option>Réservation d’une excursion</option><option>Excursion privée ou sur mesure</option><option>Groupe ou entreprise</option><option>Partenariat</option><option>Autre question</option></select>
          </div>
          <div class="field" id="fMsg"><label for="cMsg">Message</label><textarea id="cMsg" placeholder="Dates envisagées, nombre de voyageurs, demandes particulières…"></textarea><small class="err">Votre message doit contenir au moins 10 caractères.</small></div>
          <button class="btn btn-p w-full" type="submit" id="cSubmit"><svg class="ic"><use href="#i-send"/></svg>Envoyer le message</button>
          <p class="formnote"><svg class="ic"><use href="#i-shield"/></svg>Réponse sous 24 h ouvrées. Vos données ne sont pas transmises à des tiers.</p>
        </form>
      </div>
    </div>
  </section>
</main>
@endsection

@push('modals')
<div class="layer right" id="profileOverlay" role="dialog" aria-modal="true" aria-label="Mon espace voyageur" aria-hidden="true">
  <div class="scrim" data-close></div>
  <div class="sheet" tabindex="-1">
    <button class="sheet-close" id="profileClose" aria-label="Fermer"><svg class="ic"><use href="#i-x"/></svg></button>
    <div class="pf-head">
      <div class="pf-id">
        <span class="pf-avatar" id="pfAvatar">VT</span>
        <span><b id="pfName">Mon espace voyageur</b><small>Mes sorties · Dakar</small></span>
      </div>
      <div class="pf-stats">
        <div class="pf-stat"><b id="pfCountBook">0</b><small>Réservations</small></div>
        <div class="pf-stat"><b id="pfCountFav">0</b><small>Favoris</small></div>
      </div>
    </div>
    <div class="pf-body" id="profileBody"></div>
  </div>
</div>

<div class="layer" id="reviewOverlay" role="dialog" aria-modal="true" aria-label="Laisser un avis" aria-hidden="true">
  <div class="scrim" data-close></div>
  <div class="sheet sm-sheet" tabindex="-1">
    <button class="sheet-close" id="rvClose" aria-label="Fermer"><svg class="ic"><use href="#i-x"/></svg></button>
    <div class="sm-body">
      <h3>Laisser un avis</h3>
      <p>Votre retour est publié après votre excursion.</p>
      <div id="rvStars" role="radiogroup" aria-label="Note sur 5"></div>
      <form id="rvForm" novalidate>
        <div class="field"><label for="rvName">Votre nom</label><input id="rvName" type="text" placeholder="Awa D."></div>
        <div class="field"><label for="rvText">Votre avis</label><textarea id="rvText" placeholder="Excursion, guide, organisation…"></textarea></div>
        <p id="rvErr" class="hidden text-[12px] text-coral font-semibold -mt-1 mb-3">Ajoutez votre nom et un avis d’au moins 10 caractères.</p>
        <button class="btn btn-p w-full" type="submit" id="rvSubmit"><svg class="ic"><use href="#i-send"/></svg>Publier</button>
      </form>
    </div>
  </div>
</div>
@endpush

@push('scripts')
<script type="application/json" id="catalogueData">@json($catalogueJson)</script>

<script>
(function(){
'use strict';
var $=function(s,c){return (c||document).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
var reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var smooth=reduced?'auto':'smooth';
function norm(s){return String(s||'').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'')}
function esc(s){return String(s||'').replace(/[&<>"']/g,function(ch){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]})}
function fmtDate(s){try{return new Date(s+'T12:00:00').toLocaleDateString('fr-FR',{weekday:'long',day:'numeric',month:'long',year:'numeric'})}catch(e){return s}}
function load(key,fallback){try{var v=localStorage.getItem(key);return v?JSON.parse(v):fallback}catch(e){return fallback}}
function save(key,val){try{localStorage.setItem(key,JSON.stringify(val))}catch(e){}}

var catalogue=JSON.parse(document.getElementById('catalogueData').textContent||'[]');
var parSlug={};
catalogue.forEach(function(x){parSlug[x.slug]=x});

var REVIEWS=[
 {name:'Awa Diop',city:'Dakar',rating:5,text:'Gorée avec Idy : trois heures d’histoire, du ferry au dernier café. Une belle journée et un guide remarquable.',tag:'Île de Gorée',hue:'#1F5C60'},
 {name:'Jean-Marc Lefèvre',city:'Lyon',rating:5,text:'Le Saloum au couchant, en pirogue privée. Guide aux petits soins et campement très propre. Nous avons réservé Lompoul dans la foulée.',tag:'Delta du Saloum',hue:'#16494C'},
 {name:'Sarah Mitchell',city:'Londres',rating:5,text:'Demande envoyée depuis Londres, réponse en moins de deux heures. Le Lac Rose et les dunes de Niaga valent la journée.',tag:'Lac Rose',hue:'#A9553B'},
 {name:'Moussa Ndiaye',city:'Saint-Louis',rating:4,text:'Calèche dans Saint-Louis avec mes parents : le guide a adapté le rythme et le parcours. Très bonne journée.',tag:'Saint-Louis',hue:'#8C6A3F'},
 {name:'Elena Rossi',city:'Milan',rating:5,text:'Lompoul sous les étoiles et dîner aux lanternes. Tout était conforme au programme annoncé.',tag:'Lompoul',hue:'#3E8C8A'},
 {name:'Cheikh Fall',city:'Thiès',rating:5,text:'Safari à Bandia avec mes enfants : éléphants et girafes à trente mètres. Guide ponctuel, véhicule confortable.',tag:'Réserve de Bandia',hue:'#2F6D63'}
];
var NOTIFS=[
 {id:1,icon:'i-ticket',bg:'#EFF4F0',fg:'#2F5A46',title:'Réservation confirmée',body:'Île de Gorée · demain 9 h. Rendez-vous au port de Dakar, quai 3.',time:'il y a 2 h',read:false,action:'profile'},
 {id:2,icon:'i-spark',bg:'#F7F1E6',fg:'#8C6A3F',title:'Départs de décembre',body:'Le delta du Saloum ouvre trois départs supplémentaires cette semaine.',time:'il y a 5 h',read:false,action:'offer'},
 {id:3,icon:'i-info',bg:'#EEF3F2',fg:'#1F5C60',title:'Météo sur la Petite Côte',body:'Ciel dégagé prévu samedi et dimanche. Départs maintenus.',time:'hier',read:true,action:'weather'}
];
var INFO={
 cgv:{title:'Conditions de réservation',body:'<p><b>Votre demande.</b> Après l’envoi, Idy vérifie la disponibilité et vous recontacte sous 24 h ouvrées pour confirmer le rendez-vous.</p><p><b>Prestations et modalités.</b> Les éléments compris sont listés sur la fiche. Idy vous communique les modalités et éventuels frais avant toute confirmation.</p><p><b>Changement de programme.</b> En cas de météo défavorable ou d’imprévu, Idy vous contacte pour convenir ensemble d’un report ou d’une autre solution.</p>'},
 privacy:{title:'Politique de confidentialité',body:'<p><b>Les informations demandées.</b> Les coordonnées et détails de sortie sont utilisés uniquement pour répondre à votre demande et préparer votre excursion.</p><p><b>Pas de revente.</b> Vos informations ne sont pas utilisées à des fins publicitaires.</p><p><b>Une question sur vos données ?</b> Contactez Idy depuis la page Contact pour demander leur consultation ou leur suppression.</p>'}
};

var favoris=new Set(load('teranga.favoris.v2',[]).filter(function(slug){return parSlug[slug]}));
var bookings=load('teranga.historique.v2',[]);
if(!Array.isArray(bookings))bookings=[];
var historiqueNettoye=bookings.some(function(b){return Object.prototype.hasOwnProperty.call(b,'total')});
if(historiqueNettoye){bookings=bookings.map(function(b){var copie=Object.assign({},b);delete copie.total;return copie});save('teranga.historique.v2',bookings)}
var lastContact=load('teranga.contact',{nom:'',whatsapp:'',email:''});
if(!lastContact.nom&&lastContact.name)lastContact.nom=lastContact.name;
var rvRating=5, activeNav='accueil', layerStack=[], lastOpener=null, minuteurRecherche=null, requeteEnCours=null;
var urlReservation='{{ route('reservations.create') }}';
var champRecherche=$('#searchInput'), champDuree=$('#dureeSelect'), champTri=$('#sortSelect');
function markInvalid(id,bad){
  var champ=$('#'+id);
  if(!champ)return false;
  var field=champ.closest('.field');
  if(field)field.classList.toggle('invalid',!!bad);
  return !!bad;
}

/* ---------- toasts ---------- */
var toastHost=$('#toastHost');
function showToast(msg,type,action){
  type=type||'success';
  var icons={success:'i-check',warn:'i-undo',info:'i-info',danger:'i-x'};
  var el=document.createElement('div');
  el.className='toast '+type;
  el.innerHTML='<span class="tile"><svg class="ic"><use href="#'+icons[type]+'"/></svg></span><p>'+esc(msg)+'</p>'+
    (action?'<button class="act" type="button">'+esc(action.label)+'</button>':'')+
    '<button class="tx" type="button" aria-label="Fermer"><svg class="ic"><use href="#i-x"/></svg></button>';
  toastHost.appendChild(el);
  while(toastHost.children.length>3)toastHost.removeChild(toastHost.firstChild);
  var done=false;
  function kill(){if(done)return;done=true;el.classList.add('out');setTimeout(function(){el.remove()},260)}
  el.querySelector('.tx').addEventListener('click',kill);
  if(action)el.querySelector('.act').addEventListener('click',function(){action.fn();kill()});
  setTimeout(kill,action?6500:4200);
}

/* ---------- calques ---------- */
function openLayer(el){
  closeNotifs();
  if(layerStack.indexOf(el)===-1)layerStack.push(el);
  if(!lastOpener)lastOpener=document.activeElement;
  el.classList.add('open');el.setAttribute('aria-hidden','false');
  document.documentElement.classList.add('locked');
  var sheet=el.querySelector('.sheet');
  if(sheet){sheet.scrollTop=0;setTimeout(function(){sheet.focus({preventScroll:true})},80)}
}
function closeLayer(el){
  el.classList.remove('open');el.setAttribute('aria-hidden','true');
  var i=layerStack.indexOf(el);if(i>-1)layerStack.splice(i,1);
  if(!layerStack.length){document.documentElement.classList.remove('locked');
    if(lastOpener&&lastOpener.focus){try{lastOpener.focus({preventScroll:true})}catch(e){}}lastOpener=null;}
}
$$('.layer').forEach(function(l){
  l.addEventListener('click',function(e){if(e.target.hasAttribute('data-close'))closeLayer(l)});
});
document.addEventListener('keydown',function(e){
  if(e.key==='Escape'){
    if(layerStack.length)closeLayer(layerStack[layerStack.length-1]);
    else closeNotifs();
  }
});

/* ---------- révélations & compteurs ---------- */
var mobileMotion=window.matchMedia('(hover:none), (max-width:767px), (prefers-reduced-motion:reduce)').matches;
var revealIO=(!mobileMotion&&'IntersectionObserver' in window)?new IntersectionObserver(function(entries){
  entries.forEach(function(en){if(en.isIntersecting){en.target.classList.add('in');revealIO.unobserve(en.target)}});
},{threshold:.12,rootMargin:'0px 0px -5% 0px'}):null;
function watchReveals(root){
  $$('.reveal:not(.in)',root||document).forEach(function(el){
    if(revealIO)revealIO.observe(el);else el.classList.add('in');
  });
}
var statsDone=false;
function runCounters(){
  if(statsDone)return;statsDone=true;
  $$('#statsBand [data-count]').forEach(function(el){
    var target=parseFloat(el.getAttribute('data-count')),dec=parseInt(el.getAttribute('data-dec')||'0',10),t0=null;
    function step(ts){
      if(!t0)t0=ts;
      var p=Math.min((ts-t0)/1100,1),e=1-Math.pow(1-p,3),v=target*e;
      el.textContent=v.toLocaleString('fr-FR',{minimumFractionDigits:dec,maximumFractionDigits:dec});
      if(p<1)requestAnimationFrame(step);
    }
    if(reduced){el.textContent=target.toLocaleString('fr-FR',{minimumFractionDigits:dec,maximumFractionDigits:dec})}
    else requestAnimationFrame(step);
  });
}
var statsBand=$('#statsBand');
if(statsBand&&'IntersectionObserver' in window){
  var statsIO=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){runCounters();statsIO.disconnect()}})},{threshold:.3});
  statsIO.observe(statsBand);
}else runCounters();

/* ---------- filtres : l'URL est la source de vérité ---------- */
function filtreCategorie(){return $('#filtreCategorie').value||''}
function regionActive(){return $('#filtreRegion').value||''}
function modeFavoris(){return $('#filtreFavoris').value==='1'}

function construireUrl(page){
  var p=new URLSearchParams();
  var q=champRecherche.value.trim();if(q)p.set('q',q);
  if(filtreCategorie())p.set('categorie',filtreCategorie());
  if(champDuree.value)p.set('duree',champDuree.value);
  if(regionActive())p.set('region',regionActive());
  if(champTri.value&&champTri.value!=='pertinence')p.set('tri',champTri.value);
  if(modeFavoris())p.set('favoris',Array.from(favoris).slice(0,60).join(',')||'aucun');
  if(page&&page>1)p.set('page',page);
  var qs=p.toString();
  return location.pathname+(qs?'?'+qs:'');
}

function chargerResultats(mode,page){
  var url=construireUrl(page);
  var cible=$('#resultats');
  if(!cible){window.location.href=url;return}
  if(requeteEnCours)requeteEnCours.abort();
  requeteEnCours=('AbortController' in window)?new AbortController():null;
  cible.setAttribute('aria-busy','true');
  fetch(url,{
    headers:{'X-Partial':'results','X-Requested-With':'XMLHttpRequest','Accept':'text/html'},
    credentials:'same-origin',
    signal:requeteEnCours?requeteEnCours.signal:undefined
  }).then(function(reponse){
    if(!reponse.ok)throw new Error(String(reponse.status));
    return reponse.text();
  }).then(function(html){
    var tampon=document.createElement('div');
    tampon.innerHTML=html;
    var nouveau=tampon.querySelector('#resultats');
    if(!nouveau)throw new Error('fragment manquant');
    cible.replaceWith(nouveau);
    if(mode==='push')history.pushState({},'',url);
    else if(mode==='replace')history.replaceState({},'',url);
    accentuerFiltres();
    peindreFavoris();
    watchReveals(nouveau);
    var compte=$('#resultCount'),annonce=$('#annonceResultats');
    if(compte&&annonce)annonce.textContent='Résultats mis à jour : '+compte.textContent.replace(/\s+/g,' ').trim();
  }).catch(function(erreur){
    if(erreur&&erreur.name==='AbortError')return;
    window.location.href=url;
  });
}

function aucunFiltre(){
  return !filtreCategorie()&&!modeFavoris()&&!regionActive()&&!champDuree.value&&!champRecherche.value.trim();
}

function accentuerFiltres(){
  var categorie=filtreCategorie(),favorisActifs=modeFavoris();
  $$('#chipRow .chip').forEach(function(chip){
    if(chip.hasAttribute('data-favoris')){chip.classList.toggle('active',favorisActifs);return}
    var valeur=chip.getAttribute('data-categorie')||'';
    chip.classList.toggle('active',!favorisActifs&&(valeur===''?aucunFiltre():valeur===categorie));
  });
}

function peindreFavoris(){
  $$('[data-fav]').forEach(function(btn){
    var actif=favoris.has(btn.getAttribute('data-fav'));
    btn.classList.toggle('on',actif);
    btn.setAttribute('aria-pressed',actif?'true':'false');
  });
  var compteur=$('#favCount');
  if(compteur)compteur.textContent=favoris.size;
}

function toggleFav(slug){
  var ajout=!favoris.has(slug);
  if(ajout)favoris.add(slug);else favoris.delete(slug);
  save('teranga.favoris.v2',Array.from(favoris));
  peindreFavoris();
  if(modeFavoris())chargerResultats('replace',1);
  if($('#profileOverlay').classList.contains('open'))renderProfile();
  showToast(ajout?'Ajouté à vos favoris':'Retiré de vos favoris',ajout?'success':'info');
}

function setCategorie(valeur){
  $('#filtreCategorie').value=valeur;
  $('#filtreFavoris').value='0';
  $('#filtreRegion').value='';
  chargerResultats('replace',1);
}

function setRegion(valeur){
  $('#filtreRegion').value=valeur;
  $('#filtreCategorie').value='';
  $('#filtreFavoris').value='0';
  chargerResultats('replace',1);
  scrollToId('explorer');
}

function basculerFavoris(){
  $('#filtreFavoris').value=modeFavoris()?'0':'1';
  $('#filtreCategorie').value='';
  chargerResultats('replace',1);
}

function effacerFiltre(nom){
  if(nom==='q')champRecherche.value='';
  else if(nom==='categorie')$('#filtreCategorie').value='';
  else if(nom==='duree')champDuree.value='';
  else if(nom==='region')$('#filtreRegion').value='';
  else if(nom==='favoris')$('#filtreFavoris').value='0';
  chargerResultats('replace',1);
}

function reinitialiserFiltres(){
  champRecherche.value='';
  champDuree.value='';
  champTri.value='pertinence';
  $('#filtreCategorie').value='';
  $('#filtreRegion').value='';
  $('#filtreFavoris').value='0';
  chargerResultats('replace',1);
}

champRecherche.addEventListener('input',function(){
  clearTimeout(minuteurRecherche);
  minuteurRecherche=setTimeout(function(){chargerResultats('replace',1)},320);
});
champRecherche.addEventListener('search',function(){
  clearTimeout(minuteurRecherche);
  chargerResultats('replace',1);
});
champDuree.addEventListener('change',function(){chargerResultats('replace',1)});
champTri.addEventListener('change',function(){chargerResultats('replace',1)});

var filtresForm=$('#filtresForm');
if(filtresForm)filtresForm.addEventListener('submit',function(e){
  e.preventDefault();
  clearTimeout(minuteurRecherche);
  chargerResultats('replace',1);
});
window.addEventListener('popstate',function(){chargerResultats('none')});

document.addEventListener('click',function(e){
  var favori=e.target.closest('[data-fav]');
  if(favori){e.preventDefault();e.stopPropagation();toggleFav(favori.getAttribute('data-fav'));return}

  var page=e.target.closest('[data-page]');
  if(page){e.preventDefault();chargerResultats('push',parseInt(page.getAttribute('data-page'),10));scrollToId('explorer');return}

  var effacer=e.target.closest('[data-effacer]');
  if(effacer){e.preventDefault();effacerFiltre(effacer.getAttribute('data-effacer'));return}

  var reinit=e.target.closest('[data-reinitialiser]');
  if(reinit){e.preventDefault();reinitialiserFiltres();return}

  var chipFavoris=e.target.closest('[data-favoris]');
  if(chipFavoris){e.preventDefault();basculerFavoris();return}

  var categorie=e.target.closest('[data-categorie]');
  if(categorie){e.preventDefault();setCategorie(categorie.getAttribute('data-categorie')||'');return}

  var region=e.target.closest('[data-region]');
  if(region){e.preventDefault();setRegion(region.getAttribute('data-region'));return}
});

/* ---------- sélecteur de destinations ---------- */
var destButtons=$$('[data-dest]');
var heroImage=$('#heroImage'),heroRegionEl=$('#heroRegion'),heroAccroche=$('#heroAccroche'),heroLink=$('#heroLink');
destButtons.forEach(function(btn){
  btn.addEventListener('click',function(){
    destButtons.forEach(function(autre){
      autre.classList.remove('active');
      autre.setAttribute('aria-pressed','false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-pressed','true');

    var photo=btn.getAttribute('data-dest-photo');
    var nom=btn.getAttribute('data-dest-name')||'';
    var total=parseInt(btn.getAttribute('data-dest-total'),10)||0;

    if(heroImage&&photo){heroImage.src=photo;heroImage.alt=btn.getAttribute('data-dest-alt')||'';}
    if(heroRegionEl)heroRegionEl.textContent=nom;
    if(heroAccroche)heroAccroche.textContent=(btn.getAttribute('data-dest-accroche')||'')+' · '+total+' excursion'+(total>1?'s':'');
    if(heroLink)heroLink.setAttribute('data-region',nom);
  });
});

/* ---------- avis ---------- */
function starsHTML(n){
  var h='';for(var i=1;i<=5;i++)h+='<svg class="ic st'+(i<=n?'':' off')+'"><use href="#i-star"/></svg>';return h;
}
function reviewHTML(r){
  var initials=r.name.split(/\s+/).map(function(w){return w[0]}).join('').slice(0,2).toUpperCase();
  return '<article class="rcard"><header><span class="ravatar" style="background:'+r.hue+'">'+esc(initials)+'</span>'+
  '<span><b>'+esc(r.name)+'</b><small>'+esc(r.city)+'</small></span><span class="stars">'+starsHTML(r.rating)+'</span></header>'+
  '<p>« '+esc(r.text)+' »</p><span class="rtag">'+esc(r.tag)+'</span></article>';
}
function renderReviews(){
  var track=$('#revTrack');
  if(track)track.innerHTML='<div class="rev-half">'+REVIEWS.map(reviewHTML).join('')+'</div>';
}
renderReviews();

/* ---------- notifications ---------- */
var notifPanel=$('#notifPanel'),bellBtn=$('#bellBtn');
function unreadCount(){return NOTIFS.filter(function(n){return !n.read}).length}
function renderNotifs(){
  if(!notifPanel)return;
  $('#notifList').innerHTML=NOTIFS.map(function(n){
    return '<div class="nitem'+(n.read?' read':'')+'" data-nid="'+n.id+'" role="button" tabindex="0">'+
    '<span class="tile" style="background:'+n.bg+';color:'+n.fg+'"><svg class="ic"><use href="#'+n.icon+'"/></svg></span>'+
    '<span><b>'+esc(n.title)+'</b><p>'+esc(n.body)+'</p><small>'+esc(n.time)+'</small></span><span class="udot"></span></div>';
  }).join('');
  var bellDot=$('#bellDot');
  if(bellDot)bellDot.classList.toggle('hide',unreadCount()===0);
  var mk=$('#notifMarkAll');
  if(mk){
    mk.disabled=unreadCount()===0;
    mk.textContent=unreadCount()===0?'Tout est à jour':'Tout marquer comme lu';
  }
}
function closeNotifs(){if(notifPanel)notifPanel.classList.remove('open')}
if(bellBtn)bellBtn.addEventListener('click',function(e){
  e.stopPropagation();
  notifPanel.classList.toggle('open');
});
document.addEventListener('click',function(e){
  if(notifPanel&&notifPanel.classList.contains('open')&&!notifPanel.contains(e.target)&&bellBtn&&!bellBtn.contains(e.target))closeNotifs();
});
if(notifPanel){
  $('#notifMarkAll').addEventListener('click',function(){
    NOTIFS.forEach(function(n){n.read=true});renderNotifs();
  });
  $('#notifList').addEventListener('click',function(e){
    var it=e.target.closest('.nitem');if(!it)return;
    var n=NOTIFS.find(function(x){return x.id===parseInt(it.getAttribute('data-nid'),10)});
    if(!n)return;
    n.read=true;renderNotifs();closeNotifs();
    if(n.action==='profile')openProfile();
    else if(n.action==='offer'){champRecherche.value='Saloum';$('#filtreCategorie').value='';$('#filtreRegion').value='';$('#filtreFavoris').value='0';chargerResultats('replace',1);scrollToId('explorer');showToast('Trois départs ajoutés au Saloum cette semaine','info')}
    else{scrollToId('explorer')}
  });
  renderNotifs();
}

/* ---------- profil ---------- */
var profileOverlay=$('#profileOverlay');
function renderProfile(){
  var nom=(bookings[0]&&bookings[0].nom)||lastContact.nom||'Mon espace voyageur';
  $('#pfName').textContent=nom;
  $('#pfAvatar').textContent=nom.split(/\s+/).map(function(w){return w[0]}).join('').slice(0,2).toUpperCase();
  $('#pfCountBook').textContent=bookings.length;
  $('#pfCountFav').textContent=favoris.size;
  var h='<h4 class="pf-sec"><svg class="ic"><use href="#i-ticket"/></svg>Mes réservations</h4>';
  if(!bookings.length){
    h+='<div class="pf-empty"><svg class="ic"><use href="#i-ticket"/></svg>Aucune sortie enregistrée sur cet appareil pour le moment.</div>';
  }else{
    h+=bookings.map(function(b){
      var x=parSlug[b.slug]||catalogue[0]||{nom:b.nom||'Excursion',photo:null};
      var media=x.photo?'<img src="'+esc(x.photo)+'" alt="" width="52" height="44" loading="lazy">':'<svg class="scene" aria-hidden="true"><use href="#scene-hero"/></svg>';
      return '<div class="pbook"><span class="pthumb">'+media+'</span>'+
      '<span class="pinfo"><b>'+esc(x.nom)+'</b><span>'+esc(fmtDate(b.date))+' · '+b.guests+' voy.</span>'+
      '<span class="pstatus">'+esc(b.statut||'En attente')+' · '+esc(b.ref)+'</span></span>'+
      '<button class="iconbtn danger" type="button" data-cancel="'+esc(b.ref)+'" aria-label="Retirer cette réservation de cet appareil"><svg class="ic"><use href="#i-trash"/></svg></button></div>';
    }).join('');
  }
  h+='<h4 class="pf-sec mt-6"><svg class="ic st"><use href="#i-heart"/></svg>Mes favoris</h4>';
  var favorisListe=catalogue.filter(function(x){return favoris.has(x.slug)});
  if(!favorisListe.length){
    h+='<div class="pf-empty"><svg class="ic"><use href="#i-heart"/></svg>Touchez le cœur d’une excursion pour la conserver ici.</div>';
  }else{
    h+=favorisListe.map(function(x){return '<a class="favchip" href="'+urlReservation+'?excursion='+encodeURIComponent(x.slug)+'"><svg class="ic"><use href="#i-heart"/></svg>'+esc(x.nom)+'</a>'}).join('');
  }
  h+='<div class="mt-5"><a class="btn btn-p w-full" href="'+urlReservation+'"><svg class="ic"><use href="#i-calplus"/></svg>Nouvelle réservation</a></div>';
  $('#profileBody').innerHTML=h;
}
function openProfile(){renderProfile();openLayer(profileOverlay)}
var avatarBtn=$('#avatarBtn');
if(avatarBtn)avatarBtn.addEventListener('click',openProfile);
$('#profileClose').addEventListener('click',function(){closeLayer(profileOverlay)});
$('#profileBody').addEventListener('click',function(e){
  var retirer=e.target.closest('[data-cancel]');
  if(retirer){
    var ref=retirer.getAttribute('data-cancel');
    var idx=bookings.findIndex(function(b){return b.ref===ref});
    if(idx>-1){
      var retire=bookings.splice(idx,1)[0];
      save('teranga.historique.v2',bookings);renderProfile();
      showToast('Réservation '+ref+' retirée de cet appareil','warn',{label:'Rétablir',fn:function(){
        bookings.splice(Math.min(idx,bookings.length),0,retire);
        save('teranga.historique.v2',bookings);
        if(profileOverlay.classList.contains('open'))renderProfile();
        showToast('Réservation rétablie dans l’historique','success');
      }});
    }
    return;
  }
});
$$('[data-openprofile]').forEach(function(b){b.addEventListener('click',openProfile)});

/* ---------- avis : formulaire ---------- */
var reviewOverlay=$('#reviewOverlay'),rvStars=$('#rvStars');
function paintStars(n){$$('#rvStars button').forEach(function(b,i){b.classList.toggle('lit',i<n)})}
rvStars.innerHTML=[1,2,3,4,5].map(function(n){return '<button type="button" data-star="'+n+'" aria-label="'+n+' étoile'+(n>1?'s':'')+'"><svg class="ic"><use href="#i-star"/></svg></button>'}).join('');
rvStars.addEventListener('click',function(e){
  var b=e.target.closest('[data-star]');
  if(b){rvRating=parseInt(b.getAttribute('data-star'),10);paintStars(rvRating)}
});
rvStars.addEventListener('mouseover',function(e){
  var b=e.target.closest('[data-star]');
  if(b)paintStars(parseInt(b.getAttribute('data-star'),10));
});
rvStars.addEventListener('mouseleave',function(){paintStars(rvRating)});
function openReview(){rvRating=5;paintStars(5);$('#rvName').value=lastContact.name||'';$('#rvText').value='';$('#rvErr').classList.add('hidden');openLayer(reviewOverlay)}
$('#reviewOpenBtn').addEventListener('click',openReview);
var footReviewBtn=$('#footReviewBtn');
if(footReviewBtn)footReviewBtn.addEventListener('click',openReview);
$('#rvClose').addEventListener('click',function(){closeLayer(reviewOverlay)});
$('#rvForm').addEventListener('submit',function(e){
  e.preventDefault();
  var name=$('#rvName').value.trim(),text=$('#rvText').value.trim();
  if(name.length<2||text.length<10){$('#rvErr').classList.remove('hidden');return}
  REVIEWS.unshift({name:name,city:'À l’instant',rating:rvRating,text:text,tag:'Nouveau',hue:'#1F5C60'});
  renderReviews();
  closeLayer(reviewOverlay);
  showToast('Merci '+name+'. Votre avis est publié.','success');
});

/* ---------- infos légales ---------- */
var infoOverlay=$('#infoOverlay');
$$('[data-info]').forEach(function(b){
  b.addEventListener('click',function(){
    var d=INFO[b.getAttribute('data-info')];
    $('#infoTitle').textContent=d.title;
    $('#infoBody').innerHTML=d.body;
    openLayer(infoOverlay);
  });
});
$('#infoClose').addEventListener('click',function(){closeLayer(infoOverlay)});

/* ---------- contact & newsletter ---------- */
$('#contactForm').addEventListener('submit',function(e){
  e.preventDefault();
  var bad=false;
  bad=markInvalid('fName',$('#cName').value.trim().length<2)||bad;
  bad=markInvalid('fEmail',!/^\S+@\S+\.\S+$/.test($('#cEmail').value.trim()))||bad;
  bad=markInvalid('fMsg',$('#cMsg').value.trim().length<10)||bad;
  if(bad)return;
  var btn=$('#cSubmit'),old=btn.innerHTML;
  btn.disabled=true;btn.innerHTML='<svg class="ic"><use href="#i-check"/></svg>Message envoyé';
  var whatsapp=@js($whatsapp);
  var email=@js($emailAgence);
  var message=['Bonjour Idy, je m’appelle '+$('#cName').value.trim()+'.','Email : '+$('#cEmail').value.trim(),'Sujet : '+$('#cSubject').value,'',$('#cMsg').value.trim()].join('\n');
  if(whatsapp){
    window.open('https://wa.me/'+whatsapp+'?text='+encodeURIComponent(message),'_blank','noopener');
    showToast('Votre message est prêt à être envoyé à Idy sur WhatsApp.','success');
  }else if(email){
    window.location.href='mailto:'+email+'?subject='+encodeURIComponent($('#cSubject').value)+'&body='+encodeURIComponent(message);
  }else{
    showToast('Le contact direct sera bientôt disponible. Vous pouvez demander une sortie en ligne.','info');
    window.location.href='{{ route('reservations.create') }}';
    return;
  }
  e.target.reset();
  setTimeout(function(){btn.disabled=false;btn.innerHTML=old},2600);
});
['cName','cEmail','cMsg'].forEach(function(id){
  $('#'+id).addEventListener('input',function(e){e.target.closest('.field').classList.remove('invalid')});
});
var newsForm=$('#newsForm');
if(newsForm)newsForm.addEventListener('submit',function(e){
  e.preventDefault();
  var v=$('#newsEmail').value.trim();
  if(!/^\S+@\S+\.\S+$/.test(v)){showToast('Entrez une adresse email valide pour vous inscrire.','danger');return}
  $('#newsEmail').value='';
  showToast('Inscription confirmée. Vous recevrez les nouveaux départs.','success');
});
$$('[data-social]').forEach(function(b){
  b.addEventListener('click',function(){showToast('Retrouvez-nous @teranga.excursions sur '+b.getAttribute('data-social'),'info')});
});

/* ---------- navigation & défilement ---------- */
function headerOffset(){return window.innerWidth<768?64:76}
function scrollToId(id){
  if(id==='accueil'){window.scrollTo({top:0,behavior:smooth});return}
  var el=document.getElementById(id);
  if(!el)return;
  var top=el.getBoundingClientRect().top+window.scrollY-headerOffset()-10;
  window.scrollTo({top:Math.max(top,0),behavior:smooth});
}
document.addEventListener('click',function(e){
  var s=e.target.closest('[data-scroll]');
  if(!s)return;
  e.preventDefault();
  if(s.hasAttribute('data-reset')){reinitialiserFiltres()}
  scrollToId(s.getAttribute('data-scroll'));
});
var navSections=$$('[data-nav]');
var ticking=false;
function onScroll(){if(!ticking){requestAnimationFrame(updateScroll);ticking=true}}
function updateScroll(){
  ticking=false;
  var y=window.scrollY||window.pageYOffset;
  document.body.classList.toggle('scrolled',y>8);
  var probe=y+window.innerHeight*0.38,cur='accueil';
  navSections.forEach(function(s){
    if(s.getBoundingClientRect().top+y<=probe)cur=s.getAttribute('data-nav');
  });
  if(window.innerHeight+y>=document.documentElement.scrollHeight-4)cur='contact';
  if(cur!==activeNav){
    activeNav=cur;
    $$('.mainnav a').forEach(function(a){a.classList.toggle('active',a.getAttribute('data-link')===cur)});
    $$('.tab[data-link]').forEach(function(t){
      var l=t.getAttribute('data-link');
      t.classList.toggle('active',l===cur||(l==='explorer'&&cur==='destinations'));
    });
  }
}
window.addEventListener('scroll',onScroll,{passive:true});
window.addEventListener('resize',onScroll,{passive:true});

/* ---------- initialisation ---------- */
$('#yearNow').textContent=new Date().getFullYear();
accentuerFiltres();
peindreFavoris();
watchReveals(document);
updateScroll();
})();
</script>
@endpush
