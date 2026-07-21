<?php
// ================================================================
//  Models/FiliereManager.php
//  Gestion des accès BD pour la table Filieres.
// ================================================================

class FiliereManager extends BaseManager
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'Filieres';
    }

    /**
     * Retourne les filières d'un département donné.
     */
    public function findByDepartement(int $idDept): array
    {
        $stmt = $this->getCn()->prepare(
            "SELECT * FROM {$this->table} WHERE Departement = ?"
        );
        $stmt->execute([$idDept]);
        return $stmt->fetchAll();
    }
}
