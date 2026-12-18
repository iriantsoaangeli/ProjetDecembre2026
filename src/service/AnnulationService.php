<?php

namespace Bungalows\service;

use Bungalows\exceptions\ReservationException;
use Bungalows\model\Reservation;
use Bungalows\Dates;

/**
 * Annulation (niveau 3) : pénalité (R13), seuils doublés en haute saison (R14), refus et enregistrement.
 */
class AnnulationService
{
    private Reservation $reservationModel;

    public function __construct(Reservation $reservationModel)
    {
        $this->reservationModel = $reservationModel;
    }

    /**
     * R13 + R14 : pourcentage de pénalité selon les jours entre l'annulation et l'arrivée.
     * Si la nuit d'arrivée est en haute saison, les seuils sont doublés (14/7/2 → 28/14/4).
     * Jours négatifs (arrivée dépassée) : 100 %.
     */
    public function pourcentagePenalite(int $jours, bool $hauteSaison): int
    {
        $facteur = $hauteSaison ? 2 : 1;
        if ($jours >= 14 * $facteur) {
            return 0;
        }
        if ($jours >= 7 * $facteur) {
            return 30;
        }
        if ($jours >= 2 * $facteur) {
            return 70;
        }
        return 100;
    }

    /**
     * R13 : montants d'une annulation.
     * Les jours se comptent jusqu'à l'ARRIVÉE ; seule la nuit d'arrivée décide de la haute saison (R14).
     * Pénalité = net × pourcentage / 100, arrondie à l'ariary le plus proche (0,5 vers le haut).
     */
    public function calculerAnnulation(array $reservation, string $dateAnnulation): array
    {
        $jours = Dates::ecartJours($dateAnnulation, $reservation['arrivee']);
        $hauteSaison = Dates::isDateChaude($reservation['arrivee']);
        $pourcentage = $this->pourcentagePenalite($jours, $hauteSaison);

        $penalite = intdiv($reservation['net'] * $pourcentage + 50, 100);

        return [
            'jours'         => $jours,
            'pourcentage'   => $pourcentage,
            'penalite'      => $penalite,
            'remboursement' => max(0, $reservation['verse'] - $penalite),
            'resteDu'       => max(0, $penalite - $reservation['verse']),
        ];
    }

    /**
     * Refus d'annulation (section 2.4) : réservation inconnue, déjà annulée,
     * ou date d'annulation égale ou postérieure au départ (séjour terminé).
     */
    public function checkAnnulable(?array $reservation, string $dateAnnulation): void
    {
        if ($reservation === null) {
            throw new ReservationException("Réservation inconnue");
        }
        if ($reservation['statut'] === 'ANNULEE') {
            throw new ReservationException("La réservation {$reservation['id']} est déjà annulée");
        }
        if ($dateAnnulation >= $reservation['depart']) {
            throw new ReservationException("La réservation {$reservation['id']} est terminée (départ le {$reservation['depart']})");
        }
    }

    /**
     * Annule la réservation $id à la date $dateAnnulation (« AAAA-MM-JJ ») :
     * vérifie les refus, calcule les montants, puis enregistre (suppression logique).
     * Renvoie les montants calculés par calculerAnnulation().
     */
    public function annuler(int $id, string $dateAnnulation): array
    {
        $reservation = $this->reservationModel->getById($id);
        $this->checkAnnulable($reservation, $dateAnnulation);

        $montants = $this->calculerAnnulation($reservation, $dateAnnulation);
        $this->reservationModel->annuler($id, $montants['penalite'], $montants['remboursement'], $dateAnnulation);

        return $montants;
    }
}
