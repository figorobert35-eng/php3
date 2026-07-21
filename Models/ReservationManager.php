<?php
// ================================================================
//  Models/ReservationManager.php
//  Gestion des accès BD pour la table Reservations.
// ================================================================

class ReservationManager extends BaseManager
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'Reservations';
    }

    /**
     * Retourne les réservations d'une salle donnée.
     */
    public function findBySalle(int $idSalle): array
    {
        $stmt = $this->getCn()->prepare(
            "SELECT * FROM {$this->table} WHERE Salle = ?"
        );
        $stmt->execute([$idSalle]);
        return $stmt->fetchAll();
    }
}
