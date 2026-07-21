<?php
// ================================================================
//  Controllers/DepartementController.php
//  CRUD pour les départements.
// ================================================================

class DepartementController extends BaseController
{
    private DepartementManager $manager;

    public function __construct()
    {
        parent::__construct();
        $this->manager = new DepartementManager();
    }

    public function index(?int $id = null): void
    {
        $this->render('Views/Departement/vListe.php', [
            'departements' => $this->manager->findAll(),
        ]);
    }

    public function detail(?int $id = null): void
    {
        if (!$id) throw new Exception("Id département manquant.");
        $dept = $this->manager->findOne($id);
        if (!$dept) throw new Exception("Département #$id introuvable.");
        $this->render('Views/Departement/vDetail.php', ['departement' => $dept]);
    }

    public function ajouter(?int $id = null): void
    {
        $this->render('Views/Departement/vForm.php', ['departement' => null, 'modeEdit' => false]);
    }

    public function creer(?int $id = null): void
    {
        $this->manager->save(['Intitule' => trim($_POST['Intitule'] ?? '')]);
        $this->redirectTo('Departement', 'index');
    }

    public function modifier(?int $id = null): void
    {
        if (!$id) throw new Exception("Id département manquant.");
        $dept = $this->manager->findOne($id);
        if (!$dept) throw new Exception("Département #$id introuvable.");
        $this->render('Views/Departement/vForm.php', ['departement' => $dept, 'modeEdit' => true]);
    }

    public function update(?int $id = null): void
    {
        if (!$id) throw new Exception("Id département manquant.");
        $this->manager->save(['id' => $id, 'Intitule' => trim($_POST['Intitule'] ?? '')]);
        $this->redirectTo('Departement', 'index');
    }

    public function supprimer(?int $id = null): void
    {
        if (!$id) throw new Exception("Id département manquant.");
        $this->manager->delete($id);
        $this->redirectTo('Departement', 'index');
    }
}
