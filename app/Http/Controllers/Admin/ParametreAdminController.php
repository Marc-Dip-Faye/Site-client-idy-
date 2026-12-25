<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateParametresRequest;
use App\Models\Excursion;
use App\Models\Parametre;
use App\Services\MailConfigService;
use App\Services\MediaUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ParametreAdminController extends Controller
{
    public function __construct(
        private readonly MediaUploadService $media,
        private readonly MailConfigService $mailConfig,
    ) {}

    public function edit(): View
    {
        $agence = Parametre::agence();

        return view('admin.parametres.edit', [
            'agence' => $agence,
            'telephoneSepare' => Parametre::valeur('agence_telephone'),
            'paiementsTexte' => implode(', ', $agence['paiements']),
            'mailConfig' => $this->mailConfig->configurationAdmin(),
            'mailActif' => $this->mailConfig->estEnvoiReelActif(),
            'mailResume' => $this->mailConfig->resumeActif(),
        ]);
    }

    public function update(UpdateParametresRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $guidePhoto = Parametre::valeur('guide_photo');

        if ($request->hasFile('guide_photo_file')) {
            $this->media->supprimerSiLocal($guidePhoto);
            $guidePhoto = $this->media->enregistrerImage($request->file('guide_photo_file'), 'guide');
        } elseif (array_key_exists('guide_photo', $validated)) {
            $nouvelle = Excursion::urlPhoto($validated['guide_photo']);

            if ($nouvelle !== $guidePhoto) {
                $this->media->supprimerSiLocal($guidePhoto);
            }

            $guidePhoto = $nouvelle;
        }

        Parametre::definirPlusieurs([
            'agence_nom' => $validated['agence_nom'],
            'agence_email' => $validated['agence_email'] ?? null,
            'agence_whatsapp' => $validated['agence_whatsapp'] ?? null,
            'agence_telephone' => $validated['agence_telephone'] ?? null,
            'horaires' => $validated['horaires'] ?? null,
            'guide_bio' => $validated['guide_bio'] ?? null,
            'guide_photo' => $guidePhoto,
            'paiements' => $validated['paiements'] ?? null,
        ]);

        return back()->with('status', 'Les coordonnées et paramètres du site ont été enregistrés.');
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password_account' => ['required', 'current_password'],
        ], [
            'name.required' => 'Indiquez votre nom.',
            'email.required' => 'Indiquez votre adresse email de connexion.',
            'email.email' => 'L’adresse email de connexion n’est pas valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'current_password_account.required' => 'Confirmez avec votre mot de passe actuel.',
            'current_password_account.current_password' => 'Le mot de passe actuel est incorrect.',
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
        ]);

        return back()->with('status', 'Votre compte de connexion ('.$user->email.') a été mis à jour.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'Votre mot de passe a été mis à jour.');
    }

    public function updateMail(Request $request): RedirectResponse
    {
        $existant = $this->mailConfig->configurationAdmin();
        $activer = $request->boolean('mail_smtp_actif');

        $validated = $request->validate([
            'mail_smtp_actif' => ['nullable', 'boolean'],
            'mail_host' => [$activer ? 'required' : 'nullable', 'string', 'max:255'],
            'mail_port' => [$activer ? 'required' : 'nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => [$activer ? 'required' : 'nullable', 'string', 'max:255'],
            'mail_password' => [($activer && ! $existant['mot_de_passe_defini']) ? 'required' : 'nullable', 'string', 'max:255'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
        ], [
            'mail_host.required' => 'Indiquez le serveur SMTP (ex. smtp.gmail.com).',
            'mail_port.required' => 'Indiquez le port SMTP (587 ou 465).',
            'mail_username.required' => 'Indiquez l’adresse email du compte d’envoi (ex. iddrissaguide@gmail.com).',
            'mail_password.required' => 'Indiquez le mot de passe d’application SMTP (16 caractères sur Gmail).',
            'mail_from_address.email' => 'L’adresse d’expéditeur n’est pas un email valide.',
        ]);

        $this->mailConfig->enregistrer([
            'mail_smtp_actif' => $activer,
            'mail_host' => (string) ($validated['mail_host'] ?? 'smtp.gmail.com'),
            'mail_port' => (int) ($validated['mail_port'] ?? 587),
            'mail_username' => $validated['mail_username'] ?? null,
            'mail_password' => $validated['mail_password'] ?? null,
            'mail_from_address' => $validated['mail_from_address'] ?? null,
            'mail_from_name' => $validated['mail_from_name'] ?? null,
        ]);

        return back()->with('status', $activer
            ? 'Configuration SMTP enregistrée ! Cliquez sur « Envoyer un email de test » pour vérifier la réception.'
            : 'L’envoi automatique SMTP depuis l’admin a été désactivé.');
    }

    public function testMail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ], [
            'test_email.required' => 'Indiquez une adresse email où recevoir le test.',
            'test_email.email' => 'L’adresse email de test n’est pas valide.',
        ]);

        $resultat = $this->mailConfig->testerEnvoi($validated['test_email']);

        if (! $resultat['ok']) {
            return back()->with('error', $resultat['erreur']);
        }

        return back()->with('status', 'Email de test envoyé avec succès à '.$validated['test_email'].' ! Vérifiez votre boîte de réception.');
    }
}
