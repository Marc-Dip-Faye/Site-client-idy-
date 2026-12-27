@extends('layouts.admin')

@section('admin_nav', 'parametres')
@section('title', 'Paramètres & Profil — Baobab Free Life Travel')

@section('content')
<div class="admin-page-head">
  <div>
    <p class="eyebrow">Configuration du site</p>
    <h1 class="display text-[clamp(28px,5vw,38px)]">Paramètres & profil d’Idrisse</h1>
    <p class="text-[14px] text-soft mt-1">Modifiez vos coordonnées publiques (WhatsApp, téléphone, email), votre présentation et vos accès.</p>
  </div>
  <div class="flex gap-2 lg:hidden">
    <a href="{{ route('admin.destinations.index') }}" class="btn btn-ghost btn-s"><svg class="ic"><use href="#i-map"/></svg>Lieux</a>
    <a href="{{ route('admin.avis.index') }}" class="btn btn-ghost btn-s"><svg class="ic"><use href="#i-star"/></svg>Avis</a>
  </div>
</div>

@if ($errors->any())
  <div class="alert alert-error mb-5" role="alert">
    <ul class="list-disc pl-4 space-y-0.5">
      @foreach ($errors->all() as $msg)
        <li>{{ $msg }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="grid gap-6">
  <!-- 1. Coordonnées publiques (Téléphone, WhatsApp, Email) & Présentation -->
  <form method="POST" action="{{ route('admin.parametres.update') }}" enctype="multipart/form-data" class="admin-card p-5 md:p-6 space-y-5">
    @csrf @method('PUT')
    <div class="flex items-start gap-3.5 pb-4 border-b border-line">
      <span class="admin-section-icon bg-[#E7F2EF] text-sea"><svg class="ic"><use href="#i-phone"/></svg></span>
      <div>
        <p class="eyebrow">Visible sur le site public</p>
        <h2 class="font-serif text-[23px] leading-tight">Téléphone, WhatsApp, Email & présentation</h2>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-x-4">
      <div class="field">
        <label for="agence_whatsapp">Numéro WhatsApp (et téléphone principal)</label>
        <input id="agence_whatsapp" name="agence_whatsapp" type="tel" inputmode="tel" value="{{ old('agence_whatsapp', $agence['whatsapp']) }}" placeholder="+221 77 934 10 41">
        <small class="text-[11.5px] text-faint block mt-1">Utilisé pour tous les boutons « Contacter via WhatsApp » et les appels.</small>
      </div>
      <div class="field">
        <label for="agence_email">Email public & réception des demandes</label>
        <input id="agence_email" name="agence_email" type="email" value="{{ old('agence_email', $agence['email']) }}" placeholder="iddrissaguide@gmail.com">
        <small class="text-[11.5px] text-faint block mt-1">Affiché sur Contact / pied de page et destinataire des notifications.</small>
      </div>
      <div class="field">
        <label for="agence_telephone">Téléphone d’appel séparé <span class="text-faint font-normal">(facultatif)</span></label>
        <input id="agence_telephone" name="agence_telephone" type="tel" inputmode="tel" value="{{ old('agence_telephone', $telephoneSepare) }}" placeholder="Laisser vide pour utiliser le numéro WhatsApp">
      </div>
      <div class="field">
        <label for="agence_nom">Nom affiché *</label>
        <input id="agence_nom" name="agence_nom" type="text" value="{{ old('agence_nom', $agence['nom']) }}" required>
      </div>
      <div class="field">
        <label for="horaires">Horaires affichés</label>
        <input id="horaires" name="horaires" type="text" value="{{ old('horaires', $agence['horaires']) }}">
      </div>
      <div class="field">
        <label for="paiements">Moyens de paiement acceptés <span class="text-faint font-normal">(séparés par une virgule)</span></label>
        <input id="paiements" name="paiements" type="text" value="{{ old('paiements', $paiementsTexte) }}">
      </div>
    </div>

    <div class="field">
      <label for="guide_bio">Présentation sur la page « Le guide »</label>
      <textarea id="guide_bio" name="guide_bio">{{ old('guide_bio', $agence['guide_bio']) }}</textarea>
    </div>

    <div class="grid md:grid-cols-[180px_1fr] gap-4 items-start">
      <div class="img-frame rounded-[16px] aspect-[4/4] border border-line {{ $agence['guide_photo'] ? '' : 'img-ready' }}">
        <img id="guidePreview" data-img @if ($agence['guide_photo']) src="{{ \App\Models\Excursion::optimiserUrlPhoto($agence['guide_photo'], 480) }}" @endif alt="" class="{{ $agence['guide_photo'] ? '' : 'hidden' }}">
        <div id="guidePlaceholder" class="recap-placeholder !text-[13px] {{ $agence['guide_photo'] ? 'hidden' : '' }}">Photo du guide</div>
      </div>
      <div>
        <div class="field">
          <label for="guide_photo_file">Photo du guide (importer depuis l’appareil)</label>
          <input id="guide_photo_file" name="guide_photo_file" type="file" accept="image/jpeg,image/png,image/webp" data-preview-target="#guidePreview" data-preview-placeholder="#guidePlaceholder" class="!h-auto !py-2.5">
        </div>
        <div class="field !mb-0">
          <label for="guide_photo">Ou lien URL photo du guide</label>
          <input id="guide_photo" name="guide_photo" type="text" value="{{ old('guide_photo', \App\Models\Parametre::valeur('guide_photo')) }}" placeholder="https://…">
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-clay"><svg class="ic"><use href="#i-check"/></svg>Enregistrer les coordonnées et paramètres</button>
  </form>

  <!-- 2. Envoi d'emails réels aux voyageurs (Gmail / SMTP) -->
  <section id="smtp" class="admin-card p-5 md:p-6 space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-line">
      <div class="flex items-start gap-3.5">
        <span class="admin-section-icon bg-[#FDF1E8] text-clay"><svg class="ic"><use href="#i-mail"/></svg></span>
        <div>
          <p class="eyebrow">Optionnel · Envoi automatique</p>
          <h2 class="font-serif text-[23px] leading-tight">Envoi d’emails automatiques (Gmail / SMTP)</h2>
          <p class="text-[13.5px] text-soft mt-1">
            Indispensable uniquement si vous souhaitez aussi envoyer des emails automatiques en plus de WhatsApp.
          </p>
        </div>
      </div>
      @if ($mailActif)
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EFF6F2] text-ok text-[12px] font-semibold">
          <svg class="ic !w-4 !h-4"><use href="#i-check"/></svg>Envoi réel actif · {{ $mailResume }}
        </span>
      @else
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF3E6] text-clay text-[12px] font-semibold">
          <svg class="ic !w-4 !h-4"><use href="#i-info"/></svg>Non configuré (les emails ne partent pas encore)
        </span>
      @endif
    </div>

    <div class="rounded-[14px] bg-mist border border-line p-3.5 text-[13px] text-soft space-y-1">
      <p class="font-semibold text-ink">Comment activer avec Gmail ({{ $agence['email'] ?: 'iddrissaguide@gmail.com' }}) en 1 minute :</p>
      <ol class="list-decimal pl-5 space-y-0.5">
        <li>Activez la <b>validation en 2 étapes</b> sur votre compte Google (Sécurité → Validation en deux étapes).</li>
        <li>Créez un <b>Mot de passe d’application</b> (recherchez « Mots de passe des applications » dans votre compte Google) et copiez le code de 16 lettres.</li>
        <li>Collez ce code ci-dessous dans <b>Mot de passe d’application</b>, cochez <b>Activer l’envoi réel</b>, enregistrez puis lancez un test.</li>
      </ol>
    </div>

    <form method="POST" action="{{ route('admin.parametres.mail') }}" class="space-y-4">
      @csrf @method('PUT')

      <input type="hidden" name="mail_smtp_actif" value="0">
      <label class="inline-flex items-center gap-2.5 text-[14px] font-semibold text-ink cursor-pointer">
        <input type="checkbox" name="mail_smtp_actif" value="1" @checked(old('mail_smtp_actif', $mailConfig['actif'])) class="w-4 h-4 accent-sea">
        <span>Activer l’envoi réel d’emails par SMTP</span>
      </label>

      <div class="grid md:grid-cols-2 gap-x-4">
        <div class="field">
          <label for="mail_host">Serveur SMTP</label>
          <input id="mail_host" name="mail_host" type="text" value="{{ old('mail_host', $mailConfig['host']) }}" placeholder="smtp.gmail.com">
          <small class="text-[11.5px] text-faint block mt-1">Pour Gmail : <code>smtp.gmail.com</code></small>
        </div>
        <div class="field">
          <label for="mail_port">Port SMTP</label>
          <input id="mail_port" name="mail_port" type="number" min="1" max="65535" value="{{ old('mail_port', $mailConfig['port']) }}" placeholder="587">
          <small class="text-[11.5px] text-faint block mt-1">587 (TLS recommandé) ou 465 (SSL)</small>
        </div>
        <div class="field">
          <label for="mail_username">Adresse email du compte d’envoi</label>
          <input id="mail_username" name="mail_username" type="email" value="{{ old('mail_username', $mailConfig['username']) }}" placeholder="iddrissaguide@gmail.com">
        </div>
        <div class="field">
          <label for="mail_password">Mot de passe d’application SMTP</label>
          <input id="mail_password" name="mail_password" type="password" autocomplete="new-password" placeholder="{{ $mailConfig['mot_de_passe_defini'] ? '•••••••••••• (déjà enregistré — laisser vide pour conserver)' : 'Code à 16 caractères Google' }}">
          <small class="text-[11.5px] text-faint block mt-1">
            {{ $mailConfig['mot_de_passe_defini'] ? 'Un mot de passe chiffré est déjà enregistré. Laissez vide pour le garder.' : 'Stocké chiffré en base de données (pas votre mot de passe Gmail habituel).' }}
          </small>
        </div>
        <div class="field">
          <label for="mail_from_address">Adresse expéditeur affichée</label>
          <input id="mail_from_address" name="mail_from_address" type="email" value="{{ old('mail_from_address', $mailConfig['from_address']) }}" placeholder="iddrissaguide@gmail.com">
        </div>
        <div class="field">
          <label for="mail_from_name">Nom d’expéditeur affiché</label>
          <input id="mail_from_name" name="mail_from_name" type="text" value="{{ old('mail_from_name', $mailConfig['from_name']) }}" placeholder="Baobab Free Life Travel">
        </div>
      </div>

      <button type="submit" class="btn btn-p btn-s"><svg class="ic"><use href="#i-check"/></svg>Enregistrer la configuration mail</button>
    </form>

    <form method="POST" action="{{ route('admin.parametres.mail.test') }}" class="pt-4 border-t border-line flex flex-col sm:flex-row sm:items-end gap-3">
      @csrf
      <div class="field !mb-0 flex-1">
        <label for="test_email">Vérifier en conditions réelles — envoyer un email de test à :</label>
        <input id="test_email" name="test_email" type="email" value="{{ old('test_email', $agence['email'] ?: auth()->user()->email) }}" required placeholder="votre-email@gmail.com">
      </div>
      <button type="submit" class="btn btn-ghost btn-s shrink-0"><svg class="ic"><use href="#i-mail"/></svg>Envoyer un email de test</button>
    </form>
  </section>

  <!-- 3. Compte administrateur (Email de connexion) -->
  <form method="POST" action="{{ route('admin.parametres.compte') }}" class="admin-card p-5 md:p-6 space-y-4">
    @csrf @method('PUT')
    <div class="flex items-start gap-3.5 pb-4 border-b border-line">
      <span class="admin-section-icon bg-[#F2EDE4] text-ink"><svg class="ic"><use href="#i-user"/></svg></span>
      <div>
        <p class="eyebrow">Accès administrateur</p>
        <h2 class="font-serif text-[23px] leading-tight">Modifier l’email de connexion</h2>
        <p class="text-[13.5px] text-soft mt-1">Email actuel pour vous connecter à l’espace admin : <b class="text-ink">{{ auth()->user()->email }}</b></p>
      </div>
    </div>

    <div class="grid md:grid-cols-3 gap-x-4">
      <div class="field">
        <label for="account_name">Nom du compte *</label>
        <input id="account_name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required>
      </div>
      <div class="field">
        <label for="account_email">Email de connexion *</label>
        <input id="account_email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required>
      </div>
      <div class="field">
        <label for="current_password_account">Mot de passe actuel *</label>
        <input id="current_password_account" name="current_password_account" type="password" required>
      </div>
    </div>

    <button type="submit" class="btn btn-p btn-s"><svg class="ic"><use href="#i-check"/></svg>Mettre à jour mon compte</button>
  </form>

  <!-- 4. Mot de passe -->
  <form method="POST" action="{{ route('admin.parametres.password') }}" class="admin-card p-5 md:p-6 space-y-4">
    @csrf @method('PUT')
    <div class="flex items-start gap-3.5 pb-4 border-b border-line">
      <span class="admin-section-icon bg-[#FEF6E4] text-sun"><svg class="ic"><use href="#i-shield"/></svg></span>
      <div>
        <p class="eyebrow">Sécurité</p>
        <h2 class="font-serif text-[23px] leading-tight">Changer le mot de passe</h2>
      </div>
    </div>

    <div class="grid md:grid-cols-3 gap-x-4">
      <div class="field">
        <label for="current_password">Mot de passe actuel *</label>
        <input id="current_password" name="current_password" type="password" required>
      </div>
      <div class="field">
        <label for="password">Nouveau mot de passe *</label>
        <input id="password" name="password" type="password" minlength="8" required>
      </div>
      <div class="field">
        <label for="password_confirmation">Confirmer *</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>
      </div>
    </div>

    <button type="submit" class="btn btn-p btn-s">Mettre à jour le mot de passe</button>
  </form>

  <form method="POST" action="{{ route('admin.logout') }}" class="lg:hidden">
    @csrf
    <button type="submit" class="btn btn-ghost w-full !text-coral !border-coral/35">Se déconnecter de l’espace admin</button>
  </form>
</div>
@endsection
