<?php

namespace App\Services;

use App\Models\Parametre;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

final class MailConfigService
{
    /**
     * @return array{
     *     actif: bool,
     *     host: string,
     *     port: int,
     *     username: string,
     *     mot_de_passe_defini: bool,
     *     from_address: string,
     *     from_name: string
     * }
     */
    public function configurationAdmin(): array
    {
        $agence = Parametre::agence();
        $username = Parametre::valeur('mail_username') ?? (string) ($agence['email'] ?? '');

        return [
            'actif' => Parametre::valeur('mail_smtp_actif') === '1',
            'host' => Parametre::valeur('mail_host', 'smtp.gmail.com') ?? 'smtp.gmail.com',
            'port' => (int) (Parametre::valeur('mail_port', '587') ?? 587),
            'username' => $username,
            'mot_de_passe_defini' => filled(Parametre::valeur('mail_password_encrypted')),
            'from_address' => Parametre::valeur('mail_from_address') ?? $username,
            'from_name' => Parametre::valeur('mail_from_name') ?? $agence['nom'],
        ];
    }

    /**
     * @param  array{
     *     mail_smtp_actif: bool,
     *     mail_host: string,
     *     mail_port: int,
     *     mail_username: ?string,
     *     mail_password?: ?string,
     *     mail_from_address?: ?string,
     *     mail_from_name?: ?string
     * }  $data
     */
    public function enregistrer(array $data): void
    {
        $valeurs = [
            'mail_smtp_actif' => $data['mail_smtp_actif'] ? '1' : '0',
            'mail_host' => trim($data['mail_host']),
            'mail_port' => (string) $data['mail_port'],
            'mail_username' => filled($data['mail_username'] ?? null) ? trim((string) $data['mail_username']) : null,
            'mail_from_address' => filled($data['mail_from_address'] ?? null)
                ? trim((string) $data['mail_from_address'])
                : (filled($data['mail_username'] ?? null) ? trim((string) $data['mail_username']) : null),
            'mail_from_name' => filled($data['mail_from_name'] ?? null) ? trim((string) $data['mail_from_name']) : null,
        ];

        $motDePasse = isset($data['mail_password']) ? trim((string) $data['mail_password']) : '';
        if ($motDePasse !== '') {
            // Les mots de passe d'application Gmail contiennent souvent des espaces de lisibilité : on les retire.
            $nettoye = preg_replace('/\s+/', '', $motDePasse) ?? $motDePasse;
            $valeurs['mail_password_encrypted'] = Crypt::encryptString($nettoye);
        }

        Parametre::definirPlusieurs($valeurs);
        $this->appliquerSiConfigure();
    }

    public function motDePasseDechiffre(): ?string
    {
        $chiffre = Parametre::valeur('mail_password_encrypted');
        if (! filled($chiffre)) {
            return null;
        }

        try {
            return Crypt::decryptString($chiffre);
        } catch (Throwable $exception) {
            Log::warning('Impossible de déchiffrer le mot de passe SMTP.', ['error' => $exception->getMessage()]);

            return null;
        }
    }

    /**
     * Applique dynamiquement la configuration SMTP enregistrée dans l'espace admin si elle est active et complète.
     */
    public function appliquerSiConfigure(): bool
    {
        $cfg = $this->configurationAdmin();
        $password = $this->motDePasseDechiffre();

        if (! $cfg['actif'] || $cfg['host'] === '' || $cfg['username'] === '' || ! filled($password)) {
            return false;
        }

        $port = $cfg['port'] > 0 ? $cfg['port'] : 587;
        $scheme = $port === 465 ? 'smtps' : 'smtp';
        $fromAddress = $cfg['from_address'] !== '' ? $cfg['from_address'] : $cfg['username'];
        $fromName = $cfg['from_name'] !== '' ? $cfg['from_name'] : 'Baobab Free Life Travel';

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $cfg['host'],
            'mail.mailers.smtp.port' => $port,
            'mail.mailers.smtp.scheme' => $scheme,
            'mail.mailers.smtp.username' => $cfg['username'],
            'mail.mailers.smtp.password' => $password,
            'mail.mailers.smtp.timeout' => 15,
            'mail.from.address' => $fromAddress,
            'mail.from.name' => $fromName,
        ]);

        try {
            Mail::purge('smtp');
        } catch (Throwable) {
            // Aucun mailer résolu à purger.
        }

        return true;
    }

    /**
     * Indique si les emails partent réellement vers Internet (et non dans un fichier log local).
     */
    public function estEnvoiReelActif(): bool
    {
        return $this->sourceActive() !== 'non_configure';
    }

    /**
     * @return 'admin_smtp'|'env_smtp'|'env_autre'|'non_configure'
     */
    public function sourceActive(): string
    {
        if ($this->appliquerSiConfigure()) {
            return 'admin_smtp';
        }

        $default = (string) config('mail.default', 'log');

        if (in_array($default, ['log', 'array'], true)) {
            return 'non_configure';
        }

        if ($default === 'smtp') {
            $host = (string) config('mail.mailers.smtp.host', '');
            $username = config('mail.mailers.smtp.username');

            if ($host === '' || ($host === '127.0.0.1' && blank($username))) {
                return 'non_configure';
            }

            return 'env_smtp';
        }

        if (in_array($default, ['ses', 'ses-v2', 'postmark', 'resend', 'mailgun', 'sendmail'], true)) {
            return 'env_autre';
        }

        return 'non_configure';
    }

    public function resumeActif(): string
    {
        return match ($this->sourceActive()) {
            'admin_smtp' => (string) config('mail.mailers.smtp.host').' · '.(string) config('mail.mailers.smtp.username'),
            'env_smtp' => (string) config('mail.mailers.smtp.host').' (fichier .env)',
            'env_autre' => strtoupper((string) config('mail.default')).' (fichier .env)',
            default => 'Non configuré (mode local : les emails ne partent pas)',
        };
    }

    /**
     * Envoie un vrai email de test pour vérifier la configuration SMTP.
     *
     * @return array{ok: bool, erreur: ?string}
     */
    public function testerEnvoi(string $destinataire): array
    {
        if (! $this->estEnvoiReelActif()) {
            return [
                'ok' => false,
                'erreur' => 'Aucun serveur SMTP réel n’est activé. Renseignez votre email Gmail et votre mot de passe d’application ci-dessous, cochez « Activer l’envoi réel », puis enregistrez avant de tester.',
            ];
        }

        try {
            $agence = Parametre::agence();
            $nom = $agence['nom'];

            Mail::raw(
                "Bonjour,\n\nCeci est un email de test envoyé depuis l’espace d’administration de {$nom}.\n\nVotre configuration d’envoi d’emails fonctionne parfaitement : les voyageurs recevront bien leurs confirmations directement dans leur boîte mail !\n\n— {$nom}",
                static function ($message) use ($destinataire, $nom): void {
                    $message->to($destinataire)
                        ->subject('Test d’envoi d’email réussi — '.$nom);
                }
            );

            return ['ok' => true, 'erreur' => null];
        } catch (Throwable $exception) {
            Log::warning('Échec du test SMTP.', [
                'destinataire' => $destinataire,
                'error' => $exception->getMessage(),
            ]);

            return [
                'ok' => false,
                'erreur' => 'Échec de connexion au serveur mail : '.$exception->getMessage(),
            ];
        }
    }
}
