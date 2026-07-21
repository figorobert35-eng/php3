<?php
// ================================================================
//  Models/DepartementManager.php
//  Gestion des accès BD pour la table Departements.
// ================================================================

class DepartementManager extends BaseManager
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'Departements';
    }
}
