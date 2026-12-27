<?php

namespace App\Services;

use App\Enums\StatutReservation;
use App\Models\Reservation;
use App\Notifications\ReservationAnnulee;
use App\Notifications\ReservationConfirmee;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

final class ReservationConfirmationService
{
    public function __construct(private readonly MailConfigService $mailConfig) {}

    public function estEmailAutomatiqueActif(): bool
    {
        return $this->mailConfig->estEnvoiReelActif();
    }

    /**
     * @return array{
     *     email_envoye: bool,
     *     email_erreur: bool,
     *     email_non_configure: bool,
     *     whatsapp_url: string,
     *     mailto_url: string
     * }
     */
    public function confirmer(Reservation $reservation, string $canal = 'auto', ?string $messageGuide = null): array
    {
        $reservation->loadMissing('excursion');
        $messagePropre = is_string($messageGuide) && trim($messageGuide) !== '' ? trim($messageGuide) : null;

        $doitEnvoyerEmail = filled($reservation->email) && in_array($canal, ['auto', 'email', 'email_whatsapp'], true);
        $emailEnvoye = false;
        $emailErreur = false;
        $emailNonConfigure = false;

        if ($doitEnvoyerEmail) {
            if (! $this->mailConfig->estEnvoiReelActif()) {
                $emailNonConfigure = true;
            } else {
                try {
                    Notification::route('mail', (string) $reservation->email)
                        ->notify(new ReservationConfirmee($reservation, $messagePropre));
                    $emailEnvoye = true;
                } catch (Throwable $exception) {
                    $emailErreur = true;
                    Log::warning('Échec envoi email de confirmation au voyageur.', [
                        'reservation_id' => $reservation->id,
                        'email' => $reservation->email,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        $canalEnregistre = match (true) {
            $emailEnvoye && $canal === 'email_whatsapp' => 'email_whatsapp',
            $emailEnvoye => 'email',
            default => 'whatsapp',
        };

        $reservation->update([
            'statut' => StatutReservation::Confirmee,
            'vu_le' => $reservation->vu_le ?? now(),
            'confirmee_le' => now(),
            'canal_confirmation' => $canalEnregistre,
            'message_confirmation' => $messagePropre,
        ]);

        return [
            'email_envoye' => $emailEnvoye,
            'email_erreur' => $emailErreur,
            'email_non_configure' => $emailNonConfigure,
            'whatsapp_url' => $this->lienWhatsAppConfirmation($reservation, $messagePropre),
            'mailto_url' => $this->lienEmailConfirmation($reservation, $messagePropre),
        ];
    }

    /**
     * @return array{
     *     email_envoye: bool,
     *     email_erreur: bool,
     *     email_non_configure: bool,
     *     whatsapp_url: string,
     *     mailto_url: string
     * }
     */
    public function annuler(Reservation $reservation, bool $notifierEmail = false, ?string $motif = null): array
    {
        $reservation->loadMissing('excursion');
        $motifPropre = is_string($motif) && trim($motif) !== '' ? trim($motif) : null;

        $emailEnvoye = false;
        $emailErreur = false;
        $emailNonConfigure = false;

        if ($notifierEmail && filled($reservation->email)) {
            if (! $this->mailConfig->estEnvoiReelActif()) {
                $emailNonConfigure = true;
            } else {
                try {
                    Notification::route('mail', (string) $reservation->email)
                        ->notify(new ReservationAnnulee($reservation, $motifPropre));
                    $emailEnvoye = true;
                } catch (Throwable $exception) {
                    $emailErreur = true;
                    Log::warning('Échec envoi email d’annulation au voyageur.', [
                        'reservation_id' => $reservation->id,
                        'email' => $reservation->email,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        $reservation->update([
            'statut' => StatutReservation::Annulee,
            'vu_le' => $reservation->vu_le ?? now(),
        ]);

        return [
            'email_envoye' => $emailEnvoye,
            'email_erreur' => $emailErreur,
            'email_non_configure' => $emailNonConfigure,
            'whatsapp_url' => $this->lienWhatsAppAnnulation($reservation, $motifPropre),
            'mailto_url' => $this->lienEmailAnnulation($reservation, $motifPropre),
        ];
    }

    public function lienWhatsAppConfirmation(Reservation $reservation, ?string $messageGuide = null): string
    {
        $reservation->loadMissing('excursion');
        $numero = preg_replace('/\D/', '', (string) $reservation->whatsapp);

        if ($numero === '') {
            return '';
        }

        return 'https://wa.me/'.$numero.'?text='.rawurlencode($this->texteConfirmation($reservation, $messageGuide));
    }

    public function lienEmailConfirmation(Reservation $reservation, ?string $messageGuide = null): string
    {
        if (! filled($reservation->email)) {
            return '';
        }

        $reservation->loadMissing('excursion');
        $nomExcursion = $reservation->excursion?->nom ?? 'votre excursion au Sénégal';
        $sujet = 'Excursion confirmée : '.$nomExcursion.' ('.$reservation->reference.')';

        return 'mailto:'.$reservation->email.'?subject='.rawurlencode($sujet).'&body='.rawurlencode($this->texteConfirmation($reservation, $messageGuide));
    }

    public function lienWhatsAppAnnulation(Reservation $reservation, ?string $motif = null): string
    {
        $reservation->loadMissing('excursion');
        $numero = preg_replace('/\D/', '', (string) $reservation->whatsapp);

        if ($numero === '') {
            return '';
        }

        return 'https://wa.me/'.$numero.'?text='.rawurlencode($this->texteAnnulation($reservation, $motif));
    }

    public function lienEmailAnnulation(Reservation $reservation, ?string $motif = null): string
    {
        if (! filled($reservation->email)) {
            return '';
        }

        $reservation->loadMissing('excursion');
        $nomExcursion = $reservation->excursion?->nom ?? 'votre excursion';
        $sujet = 'Votre demande d’excursion : '.$nomExcursion.' ('.$reservation->reference.')';

        return 'mailto:'.$reservation->email.'?subject='.rawurlencode($sujet).'&body='.rawurlencode($this->texteAnnulation($reservation, $motif));
    }

    private function texteConfirmation(Reservation $reservation, ?string $messageGuide = null): string
    {
        $nomExcursion = $reservation->excursion?->nom ?? 'votre excursion au Sénégal';
        $date = $reservation->date_excursion->format('d/m/Y');

        $lignes = array_filter([
            'Bonjour '.$reservation->nom.', c’est Idrisse (Baobab Free Life Travel) !',
            'Bonne nouvelle : votre sortie est CONFIRMÉE.',
            'Excursion : '.$nomExcursion,
            'Date : '.$date,
            'Voyageurs : '.$reservation->voyageurs.' personne'.($reservation->voyageurs > 1 ? 's' : ''),
            filled($reservation->lieu_depart) ? 'Prise en charge : '.$reservation->lieu_depart : null,
            'Référence : '.$reservation->reference,
            filled($messageGuide) ? 'Précision : '.$messageGuide : null,
            'N’hésitez pas si vous avez une question. À très vite au Sénégal !',
        ]);

        return implode("\n", $lignes);
    }

    private function texteAnnulation(Reservation $reservation, ?string $motif = null): string
    {
        $nomExcursion = $reservation->excursion?->nom ?? 'votre excursion';
        $date = $reservation->date_excursion->format('d/m/Y');

        $lignes = array_filter([
            'Bonjour '.$reservation->nom.', c’est Idrisse (Baobab Free Life Travel).',
            'Concernant votre demande ('.$reservation->reference.') pour '.$nomExcursion.' le '.$date.', je ne pourrai malheureusement pas la maintenir à cette date.',
            filled($motif) ? $motif : null,
            'Souhaitez-vous que l’on regarde une autre date ensemble ?',
        ]);

        return implode("\n", $lignes);
    }
}
