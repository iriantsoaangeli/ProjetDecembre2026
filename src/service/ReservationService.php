<?php

namespace Bungalows\service;

use Bungalows\exceptions\ReservationException;
use Bungalows\model\Bungalow;
use Bungalows\model\MajorationJour;
use Bungalows\model\Reservation;
use Bungalows\Dates;

class ReservationService
{

    private Reservation $reservationModel;
    private Bungalow $bungalowModel;
    private MajorationJour $majorationModel;
    public function __construct(Reservation $reservationModel, Bungalow $bungalowModel, MajorationJour $majorationModel)
    {
        $this->reservationModel = $reservationModel;
        $this->bungalowModel = $bungalowModel;
        $this->majorationModel = $majorationModel;
    }
    /**
     * Lance une exception si r1 et r2 occupent le même bungalow pour au moins une nuit.
     * Le départ est exclu : arriver le jour où l'autre part n'est pas un chevauchement.
     * Les dates « AAAA-MM-JJ » se comparent correctement comme des chaînes.
     */
    public function checkSuperposition(array $r1, array $r2): void
    {
        if ($r1['id_bungalow'] !== $r2['id_bungalow']) {
            return;
        }
        if ($r1['arrivee'] < $r2['depart'] && $r2['arrivee'] < $r1['depart']) {
            throw new ReservationException(
                "La réservation {$r1['id']} chevauche la réservation {$r2['id']} sur le bungalow {$r1['id_bungalow']}"
            );
        }
    }

    public function checkSuperpositionById(int $r1, int $r2): void
    {
        $array1 = $this->reservationModel->getById($r1);
        $array2 = $this->reservationModel->getById($r2);
        $this->checkSuperposition($array1, $array2);
    }

    public function checkCapacite(int $idBungalow, int $adultes, int $enfants): bool
    {
        $capacite = $this->bungalowModel->getCapaciteById(($idBungalow));
        $places = $adultes + (int) ceil($enfants / 2);

        return $places <= $capacite;
    }

    public function hasAdultes(int $adultes): bool
    {
        return $adultes >= 1;
    }

    public function checkDureeSejour(string $arrivee, string $depart): bool
    {
        return Dates::ecartJours($arrivee, $depart) <= 30;
    }

    public function getReductionDuree(array $reservation)
    {
        $intervalles = Dates::ecartJours($reservation['arrivee'], $reservation['depart']);
        if ($intervalles >= 7 && $intervalles < 14)
            return 0.10;
        if ($intervalles >= 14)
            return 0.15;
        return 0;
    }

    /**
     * R9 : 5 % à partir de 2 séjours terminés, 8 % à partir de 5.
     * Pas de remise si une nuit du séjour DEMANDÉ est en haute saison ;
     * les anciens séjours servent seulement à compter.
     */
    public function getReductionFidelite(array $reservation)
    {
        if (Dates::isDateChaudeArray($reservation['arrivee'], $reservation['depart'])) {
            return 0;
        }
        $sejours = $this->reservationModel->getSejourByEmail($reservation['email'], date('Y-m-d'));
        // Le plus grand seuil d'abord : sinon 5 séjours tomberaient dans « >= 2 ».
        if (count($sejours) >= 5)
            return 0.08;
        if (count($sejours) >= 2)
            return 0.05;
        return 0;
    }

    public static function saisonPourcentage(string $nuit): int
    {
        $md = substr($nuit, 5);
        //haute 15/07 → 15/09, et 15/12 → 05/01 (passe d'une année à l'autre)
        if (($md >= '07-15' && $md <= '09-15') || ($md >= '12-15' || $md <= '01-15')) {
            return 150;
        }
        //moyenne 01/05 → 14/07, et 16/09 → 30/11
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        // tout le reste
        return 100;
    }

    public function getTotalReduction(array $reservation)
    {
        $reduction = [];
        $reduction[] = $this->getReductionDuree($reservation);
        $reduction[] = $this->getReductionFidelite($reservation);
        $final = $reduction[1];
        foreach ($reduction as $key => $val) {
            if ($val > $final)
                $final = $val;
        }
        return $final;
    }

    public function weekEndPourcentage(string $nuit): int
    {
        $jour = (int) date('N', strtotime($nuit));
        return $this->majorationModel->getMajorationByJour($jour);
    }

    public function prixNuit(int $base, string $nuit): int
    {
        $brut = $base * self::saisonPourcentage($nuit) * $this->weekEndPourcentage($nuit);
        return intdiv($brut + 5000, 10000); // diviser par 10000 et arrondir 0,5 plus haut
    }

    public function calculerPrixTotal(int $idBungalow, string $arrivee, string $depart): int
    {
        $base = $this->bungalowModel->getPrixByBaseById($idBungalow);
        $prixTotal = 0;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $prixTotal += $this->prixNuit($base, $nuit);
        }
        return $prixTotal;
    }

    /**
     * R10 : remise en ariary = sous_total × pourcentage / 100, arrondie à l'ariary le plus proche (0,5 vers le haut).
     * Le taux (ex. 0.10) est ramené en pourcentage entier pour calculer sans erreur d'arrondi des floats.
     */
    public function getRemise(array $reservation): int
    {
        $sousTotal = $this->calculerPrixTotal($reservation['id_bungalow'], $reservation['arrivee'], $reservation['depart']);
        $pourcentage = (int) round($this->getTotalReduction($reservation) * 100);
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    /** Net = sous-total (somme des nuits) − remise, hors taxe. */
    public function getNet(array $reservation): int
    {
        $sousTotal = $this->calculerPrixTotal($reservation['id_bungalow'], $reservation['arrivee'], $reservation['depart']);
        return $sousTotal - $this->getRemise($reservation);
    }

    /**
     * R12 : acompte payé en ligne = 30 % du net, arrondi au millier d'ariary supérieur, sans dépasser le net.
     * Si l'arrivée est dans moins de 7 jours après $aujourdhui, le net entier est exigé.
     * $aujourdhui (« AAAA-MM-JJ ») est un paramètre pour pouvoir simuler la date du jour.
     */
    public function getAcompte(array $reservation, string $aujourdhui): int
    {
        $net = $this->getNet($reservation);
        if (Dates::ecartJours($aujourdhui, $reservation['arrivee']) < 7) {
            return $net;
        }
        $trentePourcent = $net * 30 / 100;
        // Arrondi au millier supérieur : 183 600 → 183,6 milliers → 184 milliers → 184 000.
        $acompte = (int) ceil($trentePourcent / 1000) * 1000;
        return min($acompte, $net);
    }

    public function getSejourMinimal(string $arrivee, string $depart): int
    {
        $haute = false;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
            if (self::saisonPourcentage($nuit) === 150) {
                $haute = true;
            }
        }
        return $haute ? 3 : 1;
    }
    public function checkSejourMin(string $arrivee, string $depart): bool
    {
        return Dates::ecartJours($arrivee, $depart) >= $this->getSejourMinimal($arrivee, $depart);
    }
    /**
     * R11 : taxe de séjour, 2 000 Ar par adulte et par nuit, sur les 7 premières nuits.
     * Les enfants ne paient pas. La taxe n'est jamais remisée.
     */
    public function getTaxe(array $reservation): int
    {
        $nuits = Dates::ecartJours($reservation['arrivee'], $reservation['depart']);
        $nuitsTaxees = min($nuits, 7);
        $taxeParAdulte = 2000 * $nuitsTaxees;
        return $taxeParAdulte * $reservation['adultes'];
    }
}
