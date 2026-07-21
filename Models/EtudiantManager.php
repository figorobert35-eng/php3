<?php
// ================================================================
//  Models/EtudiantManager.php
//  Gestion des accès BD pour la table Etudiants.
//  Hérite de BaseManager → findAll, findOne, save, delete gratuits.
// ================================================================

class EtudiantManager extends BaseManager
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'Etudiants'; // nom exact de la table MySQL
    }

    /**
     * Retourne les étudiants d'une filière donnée.
     */
    public function findByFiliere(int $idFiliere): array
    {
        $stmt = $this->getCn()->prepare(
            "SELECT * FROM {$this->table} WHERE Filiere = ?"
        );
        $stmt->execute([$idFiliere]);
        return $stmt->fetchAll();
    }
}
