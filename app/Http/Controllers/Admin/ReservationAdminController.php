<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatutReservation;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationConfirmationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationAdminController extends Controller
{
    public function __construct(private readonly ReservationConfirmationService $confirmation) {}

    public function index(Request $request): View
    {
        $statut = (string) $request->query('statut', '');
        $q = trim((string) $request->query('q', ''));

        $query = Reservation::query()->with('excursion:id,nom,slug,region,duree')->latest();

        if ($statut === 'non_lues') {
            $query->nonLues();
        } elseif ($statutEnum = StatutReservation::tryFrom($statut)) {
            $query->avecStatut($statutEnum);
        }

        if ($q !== '') {
            $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $q);
            $query->where(function ($sub) use ($escaped): void {
                $sub->whereLike('reference', '%'.$escaped.'%', caseSensitive: false)
                    ->orWhereLike('nom', '%'.$escaped.'%', caseSensitive: false)
                    ->orWhereLike('whatsapp', '%'.$escaped.'%', caseSensitive: false)
                    ->orWhereLike('email', '%'.$escaped.'%', caseSensitive: false)
                    ->orWhereLike('lieu_depart', '%'.$escaped.'%', caseSensitive: false)
                    ->orWhereHas('excursion', fn ($ex) => $ex->whereLike('nom', '%'.$escaped.'%', caseSensitive: false));
            });
        }

        $reservations = $query->paginate(15)->withQueryString();
        $comptes = Reservation::toBase()
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');
        $nonLues = Reservation::nonLues()->count();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'statut' => $statut,
            'q' => $q,
            'comptes' => $comptes,
            'nonLues' => $nonLues,
            'total' => (int) $comptes->sum(),
        ]);
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load('excursion');
        $reservation->marquerCommeVue();

        $whatsappConfirmationUrl = $this->confirmation->lienWhatsAppConfirmation(
            $reservation,
            $reservation->message_confirmation,
        );
        $mailtoConfirmationUrl = $this->confirmation->lienEmailConfirmation(
            $reservation,
            $reservation->message_confirmation,
        );
        $emailAutoActif = $this->confirmation->estEmailAutomatiqueActif();

        return view('admin.reservations.show', compact(
            'reservation',
            'whatsappConfirmationUrl',
            'mailtoConfirmationUrl',
            'emailAutoActif',
        ));
    }

    public function updateStatut(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'statut' => ['required', Rule::enum(StatutReservation::class)],
            'canal' => ['nullable', 'in:auto,email,whatsapp,email_whatsapp'],
            'message_confirmation' => ['nullable', 'string', 'max:1000'],
            'notifier_email' => ['nullable', 'boolean'],
        ]);

        $nouveau = StatutReservation::from($validated['statut']);
        $messageGuide = $validated['message_confirmation'] ?? null;

        if ($nouveau === StatutReservation::Confirmee) {
            $canal = (string) ($validated['canal'] ?? 'whatsapp');
            $resultat = $this->confirmation->confirmer($reservation, $canal, $messageGuide);

            $statutMessage = match (true) {
                $resultat['email_envoye'] => 'Demande '.$reservation->reference.' confirmée et email envoyé directement à '.$reservation->email.'. Vous pouvez aussi prévenir '.$reservation->nom.' sur WhatsApp ci-dessous.',
                $resultat['email_non_configure'] => 'Demande '.$reservation->reference.' confirmée, mais l’envoi automatique d’email n’est pas encore configuré (Paramètres → Envoi d’emails). Utilisez le bouton WhatsApp ou Email ci-dessous pour prévenir '.$reservation->nom.' tout de suite.',
                $resultat['email_erreur'] => 'Demande '.$reservation->reference.' confirmée, mais l’envoi d’email a échoué : envoyez la confirmation via WhatsApp ci-dessous.',
                default => 'Demande '.$reservation->reference.' confirmée ! Cliquez sur le bouton vert ci-dessous pour envoyer le message prédéfini sur WhatsApp à '.$reservation->nom.'.',
            };

            return back()
                ->with('status', $statutMessage)
                ->with('confirmation_action', [
                    'type' => 'confirmee',
                    'nom' => $reservation->nom,
                    'reference' => $reservation->reference,
                    'email' => $reservation->email,
                    'email_envoye' => $resultat['email_envoye'],
                    'email_non_configure' => $resultat['email_non_configure'],
                    'email_erreur' => $resultat['email_erreur'],
                    'whatsapp_url' => $resultat['whatsapp_url'],
                    'mailto_url' => $resultat['mailto_url'],
                ]);
        }

        if ($nouveau === StatutReservation::Annulee) {
            $notifierEmail = $request->boolean('notifier_email', false);
            $resultat = $this->confirmation->annuler($reservation, $notifierEmail, $messageGuide);

            $statutMessage = match (true) {
                $resultat['email_envoye'] => 'Demande '.$reservation->reference.' annulée et email envoyé à '.$reservation->email.'.',
                $resultat['email_non_configure'] => 'Demande '.$reservation->reference.' annulée. L’envoi automatique d’email n’étant pas configuré, prévenez '.$reservation->nom.' via le bouton Email ou WhatsApp ci-dessous.',
                default => 'Demande '.$reservation->reference.' annulée. Vous pouvez prévenir '.$reservation->nom.' sur WhatsApp ci-dessous.',
            };

            return back()
                ->with('status', $statutMessage)
                ->with('confirmation_action', [
                    'type' => 'annulee',
                    'nom' => $reservation->nom,
                    'reference' => $reservation->reference,
                    'email' => $reservation->email,
                    'email_envoye' => $resultat['email_envoye'],
                    'email_non_configure' => $resultat['email_non_configure'],
                    'email_erreur' => $resultat['email_erreur'],
                    'whatsapp_url' => $resultat['whatsapp_url'],
                    'mailto_url' => $resultat['mailto_url'],
                ]);
        }

        $reservation->update([
            'statut' => $nouveau,
            'vu_le' => $reservation->vu_le ?? now(),
        ]);

        return back()->with('status', 'Demande '.$reservation->reference.' remise en attente.');
    }

    public function updateNote(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'note_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        $note = is_string($validated['note_admin'] ?? null) ? trim($validated['note_admin']) : null;

        $reservation->update([
            'note_admin' => $note !== '' ? $note : null,
            'vu_le' => $reservation->vu_le ?? now(),
        ]);

        return back()->with('status', 'Note interne enregistrée pour '.$reservation->reference.'.');
    }

    public function toutMarquerVu(): RedirectResponse
    {
        Reservation::nonLues()->update(['vu_le' => now()]);

        return back()->with('status', 'Toutes les demandes ont été marquées comme lues.');
    }

    public function nonLues(): JsonResponse
    {
        $nonLues = Reservation::nonLues()->count();
        $enAttente = Reservation::avecStatut(StatutReservation::EnAttente)->count();
        $derniere = Reservation::nonLues()
            ->with('excursion:id,nom')
            ->latest()
            ->first();

        return response()->json([
            'non_lues' => $nonLues,
            'en_attente' => $enAttente,
            'derniere' => $derniere ? [
                'id' => $derniere->id,
                'reference' => $derniere->reference,
                'nom' => $derniere->nom,
                'whatsapp' => $derniere->whatsapp,
                'email' => $derniere->email,
                'excursion' => $derniere->excursion?->nom ?? 'Excursion',
                'date' => $derniere->date_excursion->format('d/m/Y'),
                'voyageurs' => $derniere->voyageurs,
                'url' => route('admin.reservations.show', $derniere),
            ] : null,
        ]);
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $ref = $reservation->reference;
        $reservation->delete();

        return redirect()
            ->route('admin.reservations.index')
            ->with('status', 'La demande '.$ref.' a été supprimée.');
    }
}
