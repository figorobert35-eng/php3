<?php
// ================================================================
//  Controllers/EtudiantController.php
//  CRUD complet pour les étudiants.
// ================================================================

class EtudiantController extends BaseController
{
    private EtudiantManager $manager;
    private FiliereManager  $filiereManager;

    public function __construct()
    {
        parent::__construct();
        $this->manager        = new EtudiantManager();
        $this->filiereManager = new FiliereManager();
    }

    /** Liste de tous les étudiants */
    public function index(?int $id = null): void
    {
        $this->render('Views/Etudiant/vListe.php', [
            'etudiants' => $this->manager->findAll(),
        ]);
    }

    /** Détail d'un étudiant */
    public function detail(?int $id = null): void
    {
        if (!$id) throw new Exception("Id étudiant manquant.");
        $etudiant = $this->manager->findOne($id);
        if (!$etudiant) throw new Exception("Étudiant #$id introuvable.");
        $this->render('Views/Etudiant/vDetail.php', [
            'etudiant' => $etudiant,
        ]);
    }

    /** Formulaire d'ajout */
    public function ajouter(?int $id = null): void
    {
        $this->render('Views/Etudiant/vForm.php', [
            'etudiant'  => null,
            'filieres'  => $this->filiereManager->findAll(),
            'modeEdit'  => false,
        ]);
    }

    /** Traitement POST : création */
    public function creer(?int $id = null): void
    {
        $this->manager->save([
            'Nom'     => trim($_POST['Nom']    ?? ''),
            'Prenom'  => trim($_POST['Prenom'] ?? ''),
            'Filiere' => (int)($_POST['Filiere'] ?? 0),
        ]);
        $this->redirectTo('Etudiant', 'index');
    }

    /** Formulaire de modification */
    public function modifier(?int $id = null): void
    {
        if (!$id) throw new Exception("Id étudiant manquant.");
        $etudiant = $this->manager->findOne($id);
        if (!$etudiant) throw new Exception("Étudiant #$id introuvable.");
        $this->render('Views/Etudiant/vForm.php', [
            'etudiant' => $etudiant,
            'filieres' => $this->filiereManager->findAll(),
            'modeEdit' => true,
        ]);
    }

    /** Traitement POST : mise à jour */
    public function update(?int $id = null): void
    {
        if (!$id) throw new Exception("Id étudiant manquant.");
        $this->manager->save([
            'id'      => $id,
            'Nom'     => trim($_POST['Nom']    ?? ''),
            'Prenom'  => trim($_POST['Prenom'] ?? ''),
            'Filiere' => (int)($_POST['Filiere'] ?? 0),
        ]);
        $this->redirectTo('Etudiant', 'index');
    }

    /** Suppression */
    public function supprimer(?int $id = null): void
    {
        if (!$id) throw new Exception("Id étudiant manquant.");
        $this->manager->delete($id);
        $this->redirectTo('Etudiant', 'index');
    }
}
