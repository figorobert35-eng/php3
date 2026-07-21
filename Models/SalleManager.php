<?php
// ================================================================
//  Models/SalleManager.php
//  Gestion des accès BD pour la table Salles.
// ================================================================

class SalleManager extends BaseManager
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'Salles';
    }
}
