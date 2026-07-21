<?php
// ================================================================
//  Models/ProfManager.php
//  Gestion des accès BD pour la table Profs.
// ================================================================

class ProfManager extends BaseManager
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'Profs';
    }
}
