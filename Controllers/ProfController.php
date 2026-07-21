<?php
// ================================================================
//  Controllers/ProfController.php
//  CRUD pour les professeurs.
// ================================================================

class ProfController extends BaseController
{
    private ProfManager        $manager;
    private DepartementManager $deptManager;

    public function __construct()
    {
        parent::__construct();
        $this->manager     = new ProfManager();
        $this->deptManager = new DepartementManager();
    }

    public function index(?int $id = null): void
    {
        $this->render('Views/Prof/vListe.php', ['profs' => $this->manager->findAll()]);
    }

    public function detail(?int $id = null): void
    {
        if (!$id) throw new Exception("Id professeur manquant.");
        $prof = $this->manager->findOne($id);
        if (!$prof) throw new Exception("Professeur #$id introuvable.");
        $this->render('Views/Prof/vDetail.php', ['prof' => $prof]);
    }

    public function ajouter(?int $id = null): void
    {
        $this->render('Views/Prof/vForm.php', [
            'prof'         => null,
            'departements' => $this->deptManager->findAll(),
            'modeEdit'     => false,
        ]);
    }

    public function creer(?int $id = null): void
    {
        $this->manager->save([
            'Nom'         => trim($_POST['Nom']          ?? ''),
            'Prenom'      => trim($_POST['Prenom']       ?? ''),
            'Departement' => (int)($_POST['Departement'] ?? 0),
        ]);
        $this->redirectTo('Prof', 'index');
    }

    public function modifier(?int $id = null): void
    {
        if (!$id) throw new Exception("Id professeur manquant.");
        $prof = $this->manager->findOne($id);
        if (!$prof) throw new Exception("Professeur #$id introuvable.");
        $this->render('Views/Prof/vForm.php', [
            'prof'         => $prof,
            'departements' => $this->deptManager->findAll(),
            'modeEdit'     => true,
        ]);
    }

    public function update(?int $id = null): void
    {
        if (!$id) throw new Exception("Id professeur manquant.");
        $this->manager->save([
            'id'          => $id,
            'Nom'         => trim($_POST['Nom']          ?? ''),
            'Prenom'      => trim($_POST['Prenom']       ?? ''),
            'Departement' => (int)($_POST['Departement'] ?? 0),
        ]);
        $this->redirectTo('Prof', 'index');
    }

    public function supprimer(?int $id = null): void
    {
        if (!$id) throw new Exception("Id professeur manquant.");
        $this->manager->delete($id);
        $this->redirectTo('Prof', 'index');
    }
}
