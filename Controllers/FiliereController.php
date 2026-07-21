<?php
// ================================================================
//  Controllers/FiliereController.php
//  CRUD pour les filières.
// ================================================================

class FiliereController extends BaseController
{
    private FiliereManager     $manager;
    private DepartementManager $deptManager;
    private EtudiantManager    $etudiantManager;

    public function __construct()
    {
        parent::__construct();
        $this->manager         = new FiliereManager();
        $this->deptManager     = new DepartementManager();
        $this->etudiantManager = new EtudiantManager();
    }

    /** Liste de toutes les filières */
    public function index(?int $id = null): void
    {
        $this->render('Views/Filiere/vListe.php', [
            'filieres' => $this->manager->findAll(),
        ]);
    }

    /** Détail d'une filière avec ses étudiants */
    public function detail(?int $id = null): void
    {
        if (!$id) throw new Exception("Id filière manquant.");
        $filiere = $this->manager->findOne($id);
        if (!$filiere) throw new Exception("Filière #$id introuvable.");
        $this->render('Views/Filiere/vDetail.php', [
            'filiere'   => $filiere,
            'etudiants' => $this->etudiantManager->findByFiliere($id),
        ]);
    }

    /** Formulaire d'ajout */
    public function ajouter(?int $id = null): void
    {
        $this->render('Views/Filiere/vForm.php', [
            'filiere'     => null,
            'departements'=> $this->deptManager->findAll(),
            'modeEdit'    => false,
        ]);
    }

    /** Traitement POST : création */
    public function creer(?int $id = null): void
    {
        $this->manager->save([
            'Intitule'    => trim($_POST['Intitule']     ?? ''),
            'Departement' => (int)($_POST['Departement'] ?? 0),
        ]);
        $this->redirectTo('Filiere', 'index');
    }

    /** Formulaire de modification */
    public function modifier(?int $id = null): void
    {
        if (!$id) throw new Exception("Id filière manquant.");
        $filiere = $this->manager->findOne($id);
        if (!$filiere) throw new Exception("Filière #$id introuvable.");
        $this->render('Views/Filiere/vForm.php', [
            'filiere'     => $filiere,
            'departements'=> $this->deptManager->findAll(),
            'modeEdit'    => true,
        ]);
    }

    /** Traitement POST : mise à jour */
    public function update(?int $id = null): void
    {
        if (!$id) throw new Exception("Id filière manquant.");
        $this->manager->save([
            'id'          => $id,
            'Intitule'    => trim($_POST['Intitule']     ?? ''),
            'Departement' => (int)($_POST['Departement'] ?? 0),
        ]);
        $this->redirectTo('Filiere', 'index');
    }

    /** Suppression */
    public function supprimer(?int $id = null): void
    {
        if (!$id) throw new Exception("Id filière manquant.");
        $this->manager->delete($id);
        $this->redirectTo('Filiere', 'index');
    }
}
